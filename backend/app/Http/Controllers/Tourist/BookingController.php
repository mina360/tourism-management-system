<?php

namespace App\Http\Controllers\Tourist;

use App\Models\Room;
use App\Models\Trip;
use App\Models\Booking;
use App\Models\Activity;
use App\Models\FlightClass;
use App\Models\ActivityTrip;
use App\Models\Availability;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BookingParticipant;
use App\Models\RoomBooking;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class BookingController extends Controller
{
    private function canBookTrip($availability_id): bool
    {
        $cuttofDays = Setting::getValue('booking_cutoff_days', 7);
        $availability = Availability::findOrFail($availability_id);
        $availability_time = $availability->start_date; // 2025-07-09 12: 00: 00
        $before7days = Carbon::parse($availability_time)->subDays($cuttofDays); // 2025-07-02 12: 00: 00

        $now = Carbon::now(); // 2025-06-23 08: 08: 59
        $diff = $before7days->diffAsCarbonInterval($now, false);
        $diffInDays = $diff->dayz;

        // $inter = new CarbonInterval(1, 4, 3, 5, 6, 7, 9, 9);

        if ($diffInDays >= $cuttofDays) {
            return true;
        }

        return false;
    }

    private function canBookTrip2($availability_id): bool
    {
        $cutoffDays = (int) Setting::getValue('booking_cutoff_days', 7);
        $availability = Availability::findOrFail($availability_id);
        $availabilityTime = Carbon::parse($availability->start_date);

        $cutoffDate = $availabilityTime->subDays($cutoffDays);

        return Carbon::now()->lessThanOrEqualTo($cutoffDate);
    }


    public function completeBooking(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            // ✅ Booking
            'adult_num' => 'required|integer|min:0',
            'child_num' => 'required|integer|min:0',
            'notes' => 'nullable|string',
            'availability_id' => 'required|exists:availabilities,id',

            // ✅ Extra activities
            'activities' => 'nullable|array',
            'activities.*.id' => 'exists:activities,id',

            // ✅ Flights
            'flight_classes' => 'nullable|array',
            'flight_classes.*.id' => 'required_with:flight_classes|exists:flight_classes,id',
            'flight_classes.*.passenger_count' => 'required_with:flight_classes|integer|min:1',

            // ✅ Rooms
            'rooms' => 'nullable|array',
            'rooms.*.id' => 'required_with:rooms|exists:rooms,id',
            'rooms.*.room_quantity' => 'required_with:rooms|integer|min:1',

            // ✅ Participants
            'participants' => 'required|array',
            'participants.*.name' => 'required|string',
            'participants.*.birth_date' => 'required|date',
            'participants.*.passport_num' => 'sometimes|string',
            'participants.*.national_num' => 'sometimes|string',
            'user_is_participant' => 'required|boolean',
        ]);

        $availability = Availability::findOrFail($validated['availability_id']);
        $trip = $availability->trip;

        // Blacklist and canceled check
        if ($user->isBlacklistedFromTrip($trip)) {
            return response()->json(['message' => 'You are not allowed to book this trip.'], 403);
        }
        if ($trip->status === 'canceled') {
            return response()->json(['message' => 'This trip is canceled.'], 422);
        }

        return DB::transaction(function () use ($validated, $user, $availability, $trip) {

            $participants_num = $validated['adult_num'] + $validated['child_num'];

            if (! $this->canBookTrip2($availability->id)) {
                throw new \Exception('Booking is closed for this availability.');
            }

            if ($availability->capacity < $participants_num) {
                throw new \Exception('Not enough capacity in this availability.');
            }

            // ✅ Create booking
            $booking = Booking::create([
                'user_id' => $user->id,
                'adult_num' => $validated['adult_num'],
                'child_num' => $validated['child_num'],
                'availability_id' => $availability->id,
                'notes' => $validated['notes'] ?? null,
                'total_price' => $validated['adult_num'] * $trip->adult_price +
                    $validated['child_num'] * $trip->child_price,
            ]);

            // Reduce availability capacity
            $availability->decrement('capacity', $participants_num);

            // ✅ Extra activities
            if (!empty($validated['activities'])) {
                foreach ($validated['activities'] as $activityData) {
                    $activity = Activity::findOrFail($activityData['id']);
                    $activityTrip = ActivityTrip::where('activity_id', $activity->id)
                        ->where('trip_id', $trip->id)
                        ->first();

                    if (!$activityTrip || $activityTrip->activity_type !== 'extra') {
                        throw new \Exception('Invalid activity selection.');
                    }

                    $price = $activity->adult_price * $booking->adult_num +
                        $activity->child_price * $booking->child_num;

                    $booking->bookingActivities()->create([
                        'activity_trip_id' => $activityTrip->id,
                        'price' => $price,
                    ]);
                }
            }

            // ✅ Flights
            if (!empty($validated['flight_classes'])) {
                $totalSeats = collect($validated['flight_classes'])->sum('passenger_count');
                if ($participants_num > $totalSeats || $participants_num < $totalSeats) {
                    throw new \Exception('Not enough flight seats.');
                }

                foreach ($validated['flight_classes'] as $flightData) {
                    $flight = FlightClass::findOrFail($flightData['id']);
                    $booking->flightBookings()->create([
                        'flight_class_id' => $flight->id,
                        'passenger_count' => $flightData['passenger_count'],
                        'total_flight_price' => $flight->price * $participants_num,
                    ]);
                }
            }

            // ✅ Rooms
            if (!empty($validated['rooms'])) {
                $totalRoomCapacity = collect($validated['rooms'])->sum(function ($roomData) {
                    $room = Room::findOrFail($roomData['id']);
                    return $room->capacity * $roomData['room_quantity'];
                });

                if ($participants_num > $totalRoomCapacity) {
                    throw new \Exception('Not enough room capacity.');
                }

                foreach ($validated['rooms'] as $roomData) {
                    $room = Room::findOrFail($roomData['id']);
                    if ($room->hotel_id !== $trip->hotel_id) {
                        throw new \Exception('Wrong hotel selected.');
                    }

                    $booking->roomBookings()->create([
                        'room_id' => $room->id,
                        'room_quantity' => $roomData['room_quantity'],
                        'total_rooms_price' => $room->price * $roomData['room_quantity'],
                    ]);
                }
            }

            // ✅ Participants
            if ($validated['user_is_participant']) {
                if (!$user->passport_num || !$user->national_num) {
                    throw new \Exception('You must complete passport and national number in your profile.');
                }
                $booking->update(['user_is_participant' => true]);
            }

            if (count($validated['participants']) !== $participants_num) {
                throw new \Exception('Participant info count mismatch.');
            }

            foreach ($validated['participants'] as $participant) {
                $duplicate = $booking->bookingParticipants()
                    ->where('name', $participant['name'])
                    ->where('birth_date', $participant['birth_date'])
                    ->when(!empty($participant['passport_num']), fn($q) => $q->where('passport_num', $participant['passport_num']))
                    ->when(!empty($participant['national_num']), fn($q) => $q->where('national_num', $participant['national_num']))
                    ->exists();

                if ($duplicate) {
                    throw new \Exception('Duplicate participant detected.');
                }

                $booking->bookingParticipants()->create([
                    'name' => $participant['name'],
                    'birth_date' => $participant['birth_date'],
                    'national_num' => $participant['national_num'] ?? null,
                    'passport_num' => $participant['passport_num'] ?? null,
                ]);
            }

            $this->updateTotalPrice($booking);

            return response()->json([
                'message' => 'Booking completed successfully!',
                'booking' => $booking->load([
                    'bookingActivities',
                    'flightBookings',
                    'roomBookings',
                    'bookingParticipants'
                ]),
                'total_price' => $booking->total_price
            ]);
        });
    }



    public function createBooking(Request $request, $trip_id)
    {
        $user = Auth::user();
        $trip = Trip::findOrFail($trip_id);

        //Check if user is blacklisted
        if ($user->isBlacklistedFromTrip($trip)) {
            return response()->json([
                'message' => 'You are not allowed to book this trip.'
            ], 403);
        }

        if ($trip->status == 'canceled') {
            return response()->json([
                'message' => 'Sorry :( - This trip is canceled.'
            ], 422);
        }

        $validated = $request->validate([
            'adult_num' => 'required|integer',
            'child_num' => 'required|integer',
            'notes' => 'nullable|string',
            'availability_id' => 'required|exists:availabilities,id'
        ]);
        $availability = Availability::findOrFail($validated['availability_id']);

        if (! $this->canBookTrip2($availability->id)) {
            return response()->json([
                'message' => 'Booking this trip is OVER, try another availabilities'
            ], 422);
        }

        $participants_num = $validated['adult_num'] + $validated['child_num'];
        if ($availability->capacity < $participants_num) {
            return response()->json([
                'message' => 'No enough capacity in this availability , try choosing another availability!'
            ], 422);
        }
        $total_price = $validated['adult_num'] * $trip->adult_price + $validated['child_num'] * $trip->child_price;

        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->adult_num = $validated['adult_num'];
        $booking->child_num = $validated['child_num'];
        $booking->availability_id = $validated['availability_id'];
        $booking->notes = $validated['notes'] ?? null;
        $booking->total_price = $total_price;
        $booking->save();

        $availability->capacity -= ($validated['adult_num'] + $validated['child_num']);
        $availability->save();

        return response()->json([
            'message' => 'Booking created successfully.',
            'booking' => $booking
        ]);
    }

    public function selectExtraActivities(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        if (! $this->checkUserBooking($booking)) {
            return response()->json([
                'message' => 'NOT your booking !',
            ], 401);
        }

        if (!$booking->availability) {
            return response()->json([
                'message' => 'Booking has no associated availability.'
            ], 400);
        }

        $validated = $request->validate([
            'activities' => 'required|array',
            'activities.*.id' => 'exists:activities,id',
        ]);

        foreach ($validated['activities'] as $activity_id) {
            $activity = Activity::findOrFail($activity_id);

            $activityTrip = ActivityTrip::where('activity_id', $activity_id)
                ->where('trip_id', $booking->availability->trip_id)
                ->first();

            if ($activityTrip->activity_type !== 'extra') {
                return response()->json([
                    'message' => 'cannot choose from essential activities!'
                ], 422);
            }

            $price_ad = $activity->adult_price * $booking->adult_num;
            $price_ch = $activity->child_price * $booking->child_num;

            if ($activityTrip) {
                $booking->bookingActivities()->create([
                    'activity_trip_id' => $activityTrip->id,
                    'price' => $price_ad + $price_ch,
                ]);
            }
        }

        return response()->json([
            'message' => 'Extra activities added successfully.',
            'booking' => $booking->load('bookingActivities'),
            'totalActivitiesPrice' => $booking->bookingActivities()->sum('price')
        ]);
    }

    public function selectFlightsAndRooms(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        $participants_num = $booking->adult_num + $booking->child_num;

        if (! $this->checkUserBooking($booking)) {
            return response()->json([
                'message' => 'NOT your booking !'
            ], 401);
        }

        $validated = $request->validate([
            'flight_classes' => 'required|array',
            'flight_classes.*.id' => 'required|exists:flight_classes,id',
            'flight_classes.*.passenger_count' => 'required|integer',

            'rooms' => 'required|array',
            'rooms.*.id' => 'required|exists:rooms,id',
            'rooms.*.room_quantity' => 'required|integer',
        ]);

        $total_flight_seats = collect($validated['flight_classes'])->sum('passenger_count');

        if ($participants_num > $total_flight_seats) {
            return response()->json([
                'message' => 'The number of participants exceeds the total flight seats booked.'
            ], 422);
        }

        foreach ($validated['flight_classes'] as $flight_data) {
            $flight_class = FlightClass::findOrFail($flight_data['id']);

            $booking->flightBookings()->create([
                'booking_id' => $booking_id,
                'flight_class_id' => $flight_data['id'],
                'passenger_count' => $flight_data['passenger_count'],
                // 'total_flight_price' => $flight_class->price * $flight_data['passenger_count'],
                'total_flight_price' => $flight_class->price * ($booking->adult_num + $booking->child_num),
            ]);
        }

        $total_room_capacity = collect($validated['rooms'])->sum(function ($room_data) {
            $room = Room::findOrFail($room_data['id']);
            return $room->capacity * $room_data['room_quantity'];
        });

        if ($participants_num > $total_room_capacity) {
            return response()->json([
                'message' => 'The number of participants exceeds the total available room capacity.'
            ], 422);
        }

        foreach ($validated['rooms'] as $room_data) {
            $room = Room::findOrFail($room_data['id']);

            if ($booking->availability->trip->hotel_id !== $room->hotel_id) {
                return response()->json([
                    'message' => 'wrong hotel !'
                ], 422);
            }

            if ($room->capacity >= $room_data['room_quantity']) {
                $booking->roomBookings()->create([
                    'booking_id' => $booking_id,
                    'room_id' => $room_data['id'],
                    'room_quantity' => $room_data['room_quantity'],
                    'total_rooms_price' => $room->price * $room_data['room_quantity'],
                ]);
            } else {
                return response()->json([
                    'message' => 'Not enough room capacity.'
                ], 422);
            }
        }

        return response()->json([
            'message' => 'Flights & Rooms selected successfully.',
            'flightBooking' => $booking->flightBookings()->sum('total_flight_price'),
            'roomsBooking' => $booking->roomBookings()->sum('total_rooms_price')
        ]);
    }

    public function addParticipantsInfo(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);
        $user = Auth::user();

        if (! $this->checkUserBooking($booking)) {
            return response()->json([
                'message' => 'NOT your booking !'
            ], 401);
        }

        $validated = $request->validate([
            'participants' => 'required|array',
            'participants.*.name' => 'required|string',
            'participants.*.birth_date' => 'required|date',
            'participants.*.passport_num' => 'sometimes|string',
            'participants.*.national_num' => 'sometimes|string',
            'user_is_participant' => 'required|boolean'
        ]);

        if ($validated['user_is_participant']) {
            if (!$user->passport_num || !$user->national_num) {
                return response()->json([
                    'message' => 'You are participating in this trip, but your passport and national number are missing. Please update your profile.'
                ], 422);
            }

            $booking->user_is_participant = $validated['user_is_participant'];
            $booking->save();
        }

        if (count($validated['participants']) !== $booking->adult_num + $booking->child_num) {
            return response()->json([
                'message' => 'Not enough participants info!'
            ], 422);
        }

        foreach ($validated['participants'] as $participant_data) {

            $query = $booking->bookingParticipants()
                ->where('name', $participant_data['name'])
                ->where('birth_date', $participant_data['birth_date']);

            if (!empty($participant_data['passport_num'])) {
                $query->where('passport_num', $participant_data['passport_num']);
            }

            if (!empty($participant_data['national_num'])) {
                $query->where('national_num', $participant_data['national_num']);
            }

            if ($query->exists()) {
                return response()->json([
                    'message' => 'Already booked this trip for this person!'
                ], 422);
            }

            $booking->bookingParticipants()->create([
                'booking_id' => $booking_id,
                'name' => $participant_data['name'],
                'birth_date' => $participant_data['birth_date'],
                'national_num' => $participant_data['national_num'] ?? null,
                'passport_num' => $participant_data['passport_num'] ?? null,
            ]);
        }

        $this->updateTotalPrice($booking);

        return response()->json([
            'message' => 'Participants info added successfully.',
            'booking' => $booking,
            'user-participating' => $booking->user_is_participant ? $user : null,
        ]);
    }

    private function updateTotalPrice(Booking $booking)
    {
        $activityTotal = 0;
        $flightTotal = 0;
        $roomTotal = 0;

        if ($booking->bookingActivities()->exists()) {
            $activityTotal = $booking->bookingActivities()->sum('price');
        }
        if ($booking->flightBookings()->exists()) {
            $flightTotal = $booking->flightBookings()->sum('total_flight_price');
        }
        if ($booking->roomBookings()->exists()) {
            $roomTotal = $booking->roomBookings()->sum('total_rooms_price');
        }

        $total = $activityTotal + $flightTotal + $roomTotal
            + ($booking->availability->trip->adult_price * $booking->adult_num)
            + ($booking->availability->trip->child_price * $booking->child_num);


        $booking->update([
            'total_price' => $total
        ]);

        return $total;
    }

    private function checkUserBooking(Booking $booking)
    {
        if ($booking->user_id == Auth::id()) {
            return true;
        }
        return false;
    }

    public function viewBookings()
    {
        return response()->json([
            'bookings' => Booking::all()
        ]);
    }

    public function viewTripBookings($availability_id)
    {
        $availability = Availability::findOrFail($availability_id);

        return response()->json([
            'availability' => $availability->id,
            'bookings' => Booking::where('availability_id', $availability->id)->get()
        ]);
    }

    public function correctRejectedBookingOLD(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        if (! Auth::user()->id == $booking->user->id) {
            return response()->json([
                'message' => 'you cannot modify this booking'
            ], 401);
        }

        if ($booking->status !== 'rejected') {
            return response()->json([
                'message' => 'Only rejected bookings can be corrected.'
            ], 422);
        }

        // ! there is no need for the reason column :| the problem could be only because of mistake with participants info

        $reason = $booking->reason;

        if ($reason == 'participants_info') {
            $validated = $request->validate([
                'participants' => 'required|array',
                'participants.*.name' => 'required|string',
                'participants.*.birth_date' => 'required|date',
                'participants.*.passport_num' => 'sometimes|string',
                'participants.*.national_num' => 'sometimes|string',
                'user_is_participant' => 'required|boolean'
            ]);

            foreach ($validated['participants'] as $participant_data) {

                $booking->bookingParticipants()->update([
                    'booking_id' => $booking_id,
                    'name' => $participant_data['name'],
                    'birth_date' => $participant_data['birth_date'],
                    'national_num' => $participant_data['national_num'] ?? null,
                    'passport_num' => $participant_data['passport_num'] ?? null,
                ]);
            }
        } else if ($reason == 'rooms_booking') {
            $validated = $request->validate([
                'rooms' => 'required|array',
                'rooms.*.id' => 'required|exists:rooms,id',
                'rooms.*.room_quantity' => 'required|integer',
            ]);

            foreach ($validated['rooms'] as $room_data) {
                $room = Room::findOrFail($room_data['id']);

                if ($booking->availability->trip->hotel_id !== $room->hotel_id) {
                    return response()->json([
                        'message' => 'wrong hotel !'
                    ], 422);
                }

                if ($room->capacity >= $room_data['room_quantity']) {
                    $booking->roomBookings()->update([
                        'booking_id' => $booking_id,
                        'room_id' => $room_data['id'],
                        'room_quantity' => $room_data['room_quantity'],
                        'total_rooms_price' => $room->price * $room_data['room_quantity'],
                    ]);
                } else {
                    return response()->json([
                        'message' => 'Not enough room capacity.'
                    ], 422);
                }
            }
        }
    }

    public function correctRejectedBooking(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        // Ensure only the user who created the booking can edit it
        if (Auth::id() !== $booking->user_id) {
            return response()->json([
                'message' => 'You cannot modify this booking.'
            ], 401);
        }

        // Ensure booking is actually rejected
        if ($booking->status !== 'rejected') {
            return response()->json([
                'message' => 'Only rejected bookings can be corrected.'
            ], 422);
        }

        $reason = $booking->reason;

        // Fix participants info
        if ($reason === 'participants_info') {
            $validated = $request->validate([
                'participants' => 'required|array',
                'participants.*.name' => 'required|string',
                'participants.*.birth_date' => 'required|date',
                'participants.*.passport_num' => 'sometimes|string',
                'participants.*.national_num' => 'sometimes|string',
                'user_is_participant' => 'required|boolean'
            ]);

            // Remove old participants
            $booking->bookingParticipants()->delete();

            // Update user participation flag
            $booking->user_is_participant = $validated['user_is_participant'];
            $booking->save();

            // Re-add participants
            foreach ($validated['participants'] as $participant_data) {
                $booking->bookingParticipants()->create([
                    'name' => $participant_data['name'],
                    'birth_date' => $participant_data['birth_date'],
                    'national_num' => $participant_data['national_num'] ?? null,
                    'passport_num' => $participant_data['passport_num'] ?? null,
                ]);
            }
        }

        // Fix room bookings
        if ($reason === 'rooms_booking' || $reason === 'flights_or_rooms') {
            $validated = $request->validate([
                'rooms' => 'required|array',
                'rooms.*.id' => 'required|exists:rooms,id',
                'rooms.*.room_quantity' => 'required|integer|min:1',
            ]);

            $booking->roomBookings()->delete();

            foreach ($validated['rooms'] as $room_data) {
                $room = Room::findOrFail($room_data['id']);

                if ($room->hotel_id !== $booking->availability->trip->hotel_id) {
                    return response()->json([
                        'message' => 'Room belongs to the wrong hotel.'
                    ], 422);
                }

                $booking->roomBookings()->create([
                    'room_id' => $room->id,
                    'room_quantity' => $room_data['room_quantity'],
                    'total_rooms_price' => $room->price * $room_data['room_quantity'],
                ]);
            }
        }

        // Fix flight bookings if needed
        if ($reason === 'flights_booking' || $reason === 'flights_or_rooms') {
            $validated = $request->validate([
                'flight_classes' => 'required|array',
                'flight_classes.*.id' => 'required|exists:flight_classes,id',
                'flight_classes.*.passenger_count' => 'required|integer|min:1',
            ]);

            $booking->flightBookings()->delete();

            foreach ($validated['flight_classes'] as $flight_data) {
                $flight_class = FlightClass::findOrFail($flight_data['id']);

                $booking->flightBookings()->create([
                    'flight_class_id' => $flight_class->id,
                    'passenger_count' => $flight_data['passenger_count'],
                    'total_flight_price' => $flight_class->price * $flight_data['passenger_count'],
                ]);
            }
        }

        // Recalculate total price
        $this->updateTotalPrice($booking);

        return response()->json([
            'message' => 'Rejected booking corrected successfully.',
            'booking' => $booking->fresh()
        ]);
    }


    public function cancelMyBookingOLD($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        if ($booking->status === 'canceled') {
            return response()->json([
                'message' => 'This booking is already canceled.'
            ], 422);
        }

        //availability capacity should be retrieved
        $availability = $booking->availability;
        $availability->capacity += ($booking->adult_num + $booking->child_num);
        $availability->save();

        //booking participants, booking rooms, booking flights, bookig activities, should be deleted
        $booking->bookingParticipants()->delete();
        $booking->bookingActivities()->delete();
        $booking->roomBookings()->delete();
        $booking->flightBookings()->delete();

        //and the booking status should be converted to canceled
        $booking->status = 'canceled';
        $booking->save();

        //should see how many money should we take from the user
        $daysLeftToTrip = now()->diffInDays(Carbon::parse($availability->start_date), false);
        if ($daysLeftToTrip < 0) {
            $daysLeftToTrip = 0;
        }

        if ($daysLeftToTrip >= 10) $percent = 0;
        else if ($daysLeftToTrip >= 7 && $daysLeftToTrip < 10) $percent = 25;
        else if ($daysLeftToTrip < 7) $percent = 50;
        $amount = $booking->total_price * ($percent / 100);

        //retrieve $amount after setting stripe payment.

        // ?? $booking->delete();

        return response()->json([
            'message' => 'You canceled this booking , we will take ' . $amount . ' from your stripe account.'
        ]);
    }

    public function cancelMyBooking($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        if ($booking->status === 'canceled') {
            return response()->json([
                'message' => 'This booking is already canceled.'
            ], 422);
        }

        DB::transaction(function () use ($booking) {
            // Refund calculation based on proximity to trip date
            $availability = $booking->availability;
            $daysLeftToTrip = now()->diffInDays(Carbon::parse($availability->start_date), false);
            $daysLeftToTrip = max(0, $daysLeftToTrip);

            if ($daysLeftToTrip >= 10) {
                $penaltyPercent = 0;
            } elseif ($daysLeftToTrip >= 7) {
                $penaltyPercent = 25;
            } else {
                $penaltyPercent = 50;
            }

            $penaltyAmount = $booking->total_price * ($penaltyPercent / 100);

            //  Restore capacity
            $availability->capacity += ($booking->adult_num + $booking->child_num);
            $availability->save();

            // Delete all related records
            $booking->bookingParticipants()->delete();
            $booking->bookingActivities()->delete();
            $booking->roomBookings()->delete();
            $booking->flightBookings()->delete();

            // Mark as canceled
            $booking->status = 'canceled';
            $booking->save();

            // TODO: Process Stripe refund or deduction
            // Stripe::charge($user, $penaltyAmount);
        });

        return response()->json([
            'message' => 'You canceled this booking. A penalty will be applied based on how close the trip date is.'
        ]);
    }
}
