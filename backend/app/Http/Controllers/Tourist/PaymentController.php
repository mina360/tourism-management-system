<?php

namespace App\Http\Controllers\Tourist;

use Exception;
use Stripe\Refund;
use Stripe\Stripe;
use App\Models\Booking;
use Stripe\Customer;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Process Stripe payment for a booking using token.
     */
    public function processPayment(Request $request, $booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        // Authorization
        if ($booking->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($booking->status !== 'accepted') {
            return response()->json(['message' => 'Booking not approved yet.'], 422);
        }

        if ($booking->payment_status === 'paid') {
            return response()->json(['message' => 'Already paid.'], 422);
        }

        $request->validate([
            // 'use_points' => 'boolean',
            'points_to_use' => 'nullable|integer|min:0',
            'token' => 'nullable|string', // required only if Stripe charge needed
        ]);

        $user = $booking->user;
        $settings = Setting::pluck('value', 'key'); // assume helper for settings table
        $pointValue = $settings['point_value'] ?? 1;   // how much 1 point is worth

        $totalAmount = $booking->total_price;
        $amountCoveredByPoints = 0;
        $pointsToDeduct = 0;

        if ($request->points_to_use > 0) {
            $requestedPoints = $request->points_to_use;

            if ($requestedPoints > $user->points_balance) {
                return response()->json(['message' => 'Not enough points'], 422);
            }

            $maxPointsAllowed = floor($totalAmount / $pointValue);

            // Don't allow using more points than needed
            $pointsToDeduct = min($requestedPoints, $maxPointsAllowed);
            $amountCoveredByPoints = $pointsToDeduct * $pointValue;
        }

        $amountLeftForStripe = $totalAmount - $amountCoveredByPoints;

        try {
            // Deduct points first (tentatively)
            if ($pointsToDeduct > 0) {
                $user->decrement('points_balance', $pointsToDeduct);
            }

            $stripePaymentIntent = null;
            $stripePaymentMethod = null;

            if ($amountLeftForStripe > 0) {
                if (!$request->token) {
                    // restore points if no token provided
                    if ($pointsToDeduct > 0) {
                        $user->increment('points_balance', $pointsToDeduct);
                    }
                    return response()->json(['message' => 'Card token required'], 422);
                }

                // Create or retrieve Stripe Customer
                $customer = $booking->stripe_customer_id
                    ? Customer::retrieve($booking->stripe_customer_id)
                    : Customer::create([
                        'email' => $user->email,
                        'metadata' => ['booking_id' => $booking->id],
                    ]);

                if (!$booking->stripe_customer_id) {
                    $booking->update(['stripe_customer_id' => $customer->id]);
                }

                // Create PaymentMethod from token
                $paymentMethod = PaymentMethod::create([
                    'type' => 'card',
                    'card' => ['token' => $request->token],
                ]);

                // Attach to customer
                $paymentMethod->attach(['customer' => $customer->id]);

                // Create PaymentIntent for remaining amount
                $stripePaymentIntent = PaymentIntent::create([
                    'amount' => intval($amountLeftForStripe * 100), // cents
                    'currency' => env('PAYMENT_CURRENCY', 'usd'),
                    'customer' => $customer->id,
                    'payment_method' => $paymentMethod->id,
                    'confirmation_method' => 'automatic',
                    'confirm' => true,
                    'payment_method_types' => ['card'],
                    'metadata' => ['booking_id' => $booking->id],
                ]);

                $stripePaymentMethod = $paymentMethod;
            }

            // Booking update
            $booking->update([
                'stripe_payment_intent_id' => $stripePaymentIntent?->id,
                'stripe_payment_method_id' => $stripePaymentMethod?->id,
                'payment_method' => $amountLeftForStripe > 0 ? 'stripe' : 'points',
                // 'payment_status' => ($amountLeftForStripe === 0 || $stripePaymentIntent->status === 'succeeded') ? 'paid' : 'pending',
                // 'paid_at' => ($amountLeftForStripe === 0 || $stripePaymentIntent->status === 'succeeded') ? now() : null,
                'payment_status' => ($amountLeftForStripe === 0 || $stripePaymentIntent?->status === 'succeeded') ? 'paid' : 'pending',
                'paid_at' => ($amountLeftForStripe === 0 || $stripePaymentIntent?->status === 'succeeded') ? now() : null,
            ]);

            return response()->json([
                'message' => 'Payment processed successfully',
                'payment_type' => $amountLeftForStripe > 0 ? 'mixed/card' : 'points',
                'points_used' => $pointsToDeduct,
                'amount_from_points' => $amountCoveredByPoints,
                'amount_from_card' => $amountLeftForStripe,
                'status' => $booking->payment_status,
                'client_secret' => $stripePaymentIntent?->client_secret,
                'points' => $user->points_balance
            ]);
        } catch (Exception $e) {
            // rollback points if Stripe failed
            if ($pointsToDeduct > 0) {
                $user->increment('points_balance', $pointsToDeduct);
            }

            return response()->json([
                'message' => 'Payment failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Refund a booking safely.
     */
    public function refundBooking($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        if ($booking->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$booking->stripe_payment_intent_id) {
            return response()->json(['message' => 'No payment found to refund'], 422);
        }

        if ($booking->stripe_refund_id) {
            return response()->json([
                'message' => 'Refund already issued',
                'refund_id' => $booking->stripe_refund_id,
            ], 200);
        }

        try {
            $refund = Refund::create([
                'payment_intent' => $booking->stripe_payment_intent_id,
            ]);

            $booking->update([
                'payment_status' => 'refunded',
                'paid_at' => null,
                'stripe_refund_id' => $refund->id,
            ]);

            return response()->json([
                'message' => 'Refund successful',
                'refund' => $refund,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Refund failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}



// public function processPayment(Request $request, $booking_id)
    // {
    //     $booking = Booking::findOrFail($booking_id);

    //     // Authorization
    //     if ($booking->user_id !== Auth::id()) {
    //         return response()->json(['message' => 'Unauthorized'], 403);
    //     }

    //     if ($booking->status !== 'accepted') {
    //         return response()->json(['message' => 'Booking not approved yet.'], 422);
    //     }

    //     if ($booking->payment_status === 'paid') {
    //         return response()->json(['message' => 'Already paid.'], 422);
    //     }

    //     $request->validate([
    //         'token' => 'required|string',
    //     ]);

    //     try {
    //         // Create or retrieve Stripe Customer
    //         $customer = $booking->stripe_customer_id
    //             ? Customer::retrieve($booking->stripe_customer_id)
    //             : Customer::create([
    //                 'email' => $booking->user->email,
    //                 'metadata' => ['booking_id' => $booking->id],
    //             ]);

    //         if (!$booking->stripe_customer_id) {
    //             $booking->update(['stripe_customer_id' => $customer->id]);
    //         }

    //         // Create PaymentMethod from token
    //         $paymentMethod = PaymentMethod::create([
    //             'type' => 'card',
    //             'card' => ['token' => $request->token],
    //         ]);

    //         // Attach to customer
    //         $paymentMethod->attach(['customer' => $customer->id]);

    //         // Create PaymentIntent
    //         $paymentIntent = PaymentIntent::create([
    //             'amount' => intval($booking->total_price * 100),
    //             'currency' => env('PAYMENT_CURRENCY', 'usd'),
    //             'customer' => $customer->id,
    //             'payment_method' => $paymentMethod->id,
    //             'confirmation_method' => 'automatic',
    //             'confirm' => true,
    //             'payment_method_types' => ['card'],  // <-- add this line
    //             'metadata' => ['booking_id' => $booking->id],
    //         ]);


    //         // Update booking
    //         $booking->update([
    //             'stripe_payment_intent_id' => $paymentIntent->id,
    //             'stripe_payment_method_id' => $paymentMethod->id,
    //             'payment_method' => 'stripe',
    //             'payment_status' => $paymentIntent->status === 'succeeded' ? 'paid' : 'pending',
    //             'paid_at' => $paymentIntent->status === 'succeeded' ? now() : null,
    //         ]);

    //         return response()->json([
    //             'client_secret' => $paymentIntent->client_secret,
    //             'status' => $paymentIntent->status,
    //         ]);
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'message' => 'Payment failed: ' . $e->getMessage(),
    //         ], 500);
    //     }laragon
    // }
