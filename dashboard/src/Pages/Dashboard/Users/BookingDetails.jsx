import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import { User } from "../../../Context/UserContext";
import "./BookingDetails.css";

export default function BookingDetails() {
    const { booking_id } = useParams();
    const [booking, setBooking] = useState(null);
    const [availability, setAvailability] = useState(null);
    const [modal, setModal] = useState(null);
    const [rejectReason, setRejectReason] = useState("");
    const context = useContext(User);
    const token = context.auth.token;
    const navigate = useNavigate();

    useEffect(() => {
        fetchBooking();
    }, [booking_id, token]);

    const fetchBooking = () => {
        axios
            .get(`http://localhost:8000/api/bookings/${booking_id}/details`, {
                headers: {
                    Accept: "application/json",
                    Authorization: "Bearer " + token,
                },
            })
            .then((res) => {
                setBooking(res.data.booking_details);
                setAvailability(res.data.avai);
            })
            .catch((err) => console.log(err));
    };

    // Handle Accept
    const handleAccept = () => {
        axios
            .post(
                `http://localhost:8000/api/bookings/${booking_id}/accept`,
                {},
                { headers: { Authorization: "Bearer " + token } }
            )
            .then((res) => {
                alert(res.data.message);
                fetchBooking();
            })
            .catch((err) => console.log(err));
    };

    // Handle Reject (with modal)
    const handleRejectBooking = () => {
        if (!rejectReason.trim()) {
            alert("Please enter a rejection reason.");
            return;
        }
        axios
            .post(
                `http://localhost:8000/api/bookings/${booking_id}/reject`,
                { reason: rejectReason },
                { headers: { Authorization: "Bearer " + token } }
            )
            .then((res) => {
                alert(res.data.message + "\n" + res.data.reason);
                setModal(null);
                setRejectReason("");
                fetchBooking();
            })
            .catch((err) => {
                if (err.response?.data?.errors) {
                    alert(
                        "Invalid reason. Allowed reasons: " +
                            Object.values(err.response.data.errors).join(", ")
                    );
                } else {
                    console.log(err);
                }
            });
    };

    if (!booking) return <p>Loading booking details...</p>;

    const statusColors = {
        accepted: "green",
        rejected: "red",
        pending: "blue",
    };

    const paymentColors = {
        paid: "green",
        pending: "blue",
        "un paid": "red",
    };

    // Calculate average rating
    const avgRating =
        availability?.trip?.ratings?.length > 0
            ? (
                    availability.trip.ratings.reduce(
                        (sum, r) => sum + parseFloat(r.rating),
                        0
                    ) / availability.trip.ratings.length
                ).toFixed(1)
            : "No ratings";

    // Map booking activities into a quick lookup for chosen extras
    const chosenActivityIds = new Set(
        booking.booking_activities.map((a) => a.activity_trip?.activity_id)
    );

    return (
        <div className="booking-details-card">
            {/* Back Button */}
            <button className="btn-back" onClick={() => navigate(-1)}>
                ← Back
            </button>

            {/* Header */}
            <div className="booking-header">
                <h2>
                    Booking Details -{" "}
                    <span>
                        {booking.user?.name
                            ? booking.user.name
                            : `User #${booking.user_id}`}
                    </span>
                </h2>
                <div className="status-actions">
                    <div
                        className="status-box"
                        style={{ background: statusColors[booking.status] || "gray" }}
                    >
                        {booking.status}
                    </div>

                    {/* Show Accept/Reject buttons only if pending */}
                    {booking.status === "pending" && (
                        <div className="action-buttons">
                            <button className="btn-accept" onClick={handleAccept}>
                                Accept
                            </button>
                            <button
                                className="btn-reject"
                                onClick={() => setModal("reject")}
                            >
                                Reject
                            </button>
                        </div>
                    )}
                </div>
            </div>

            {/* Payment Info */}
            <div className="payment-info">
                <div
                    className="payment-box"
                    style={{ background: paymentColors[booking.payment_status] || "gray" }}
                >
                    {booking.payment_status}
                </div>
                <p className="price-box">Total: ${booking.total_price}</p>
            </div>

            {/* Trip Info */}
            {availability && (
                <div className="trip-info">
                    <h3>{availability.trip?.title}</h3>
                    <p>
                        {availability.start_date} → {availability.end_date}
                    </p>
                    <p>
                        Status: {availability.status} | Capacity:{" "}
                        {availability.capacity}
                    </p>

                    {/* Trip image */}
                    {availability.trip?.image_path ? (
                        <div className="trip-image">
                            <img
                                src={`http://localhost:8000/storage/${availability.trip.image_path}`}
                                alt="Trip"
                                style={{
                                    width: "100%",
                                    height: "100%",
                                    borderRadius: "10px",
                                    objectFit: "cover",
                                }}
                            />
                        </div>
                    ) : (
                        <div className="trip-image">No Image Available</div>
                    )}

                    {/* Rating */}
                    <div className="trip-rating">
                        {avgRating !== "No ratings"
                            ? `⭐ ${avgRating} / 5`
                            : "No ratings yet"}
                    </div>

                    {/* Guider */}
                    {availability.trip?.guider && (
                        <p>
                            <strong>Tour Guide:</strong>{" "}
                            {availability.trip.guider.name}
                        </p>
                    )}
                </div>
            )}

            {/* Activities */}
            <div className="activities-section">
                <h3>Activities</h3>
                {availability?.trip?.activities?.length === 0 ? (
                    <p>No activities.</p>
                ) : (
                    <div className="activity-cards">
                        {availability.trip.activities.map((a) => {
                            const chosen = chosenActivityIds.has(a.id);
                            return (
                                <div
                                    key={a.id}
                                    className="activity-card"
                                    style={{
                                        background: chosen
                                            ? "rgba(0, 128, 0, 0.1)" // chosen extra activity
                                            : "rgba(255,255,255,1)", // default
                                    }}
                                >
                                    <div>
                                        <h4>{a.name}</h4>
                                    </div>
                                    <div className="activity-type">
                                        {a.pivot?.activity_type}
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>

            {/* Rooms */}
            <div className="rooms-section">
                <h3>Room Bookings</h3>
                {booking.room_bookings.length === 0 ? (
                    <p>No rooms.</p>
                ) : (
                    booking.room_bookings.map((r) => (
                        <div key={r.id} className="room-card">
                            <p>
                                <strong>Hotel:</strong> {r.room?.hotel?.name}
                            </p>
                            <p>
                                {r.room?.type} — Qty: {r.room_quantity}, Price: $
                                {r.total_rooms_price}
                            </p>
                        </div>
                    ))
                )}
            </div>

            {/* Flights */}
            <div className="flights-section">
                <h3>Flights</h3>
                {booking.flight_bookings.length === 0 ? (
                    <p>No flights.</p>
                ) : (
                    booking.flight_bookings.map((f) => (
                        <div key={f.id} className="flight-card">
                            <p>
                                Class: {f.flight_class?.class} — Passengers:{" "}
                                {f.passenger_count} — Total: $
                                {f.total_flight_price}
                            </p>
                        </div>
                    ))
                )}
            </div>

            {/* Participants */}
            <div className="participants-section">
                <h3>Participants</h3>
                <p>
                    Adults: {booking.adult_num} | Children: {booking.child_num}
                </p>
                {booking.booking_participants.length === 0 ? (
                    <p>No participants.</p>
                ) : (
                    <ul>
                        {booking.booking_participants.map((p) => (
                            <li key={p.id}>
                                <strong>{p.name}</strong> — DOB: {p.birth_date},
                                Passport: {p.passport_num}, National ID:{" "}
                                {p.national_num}
                            </li>
                        ))}
                    </ul>
                )}
            </div>

            {/* Reject Modal */}
            {modal === "reject" && (
                <div className="modal-backdrop">
                    <div className="modal">
                        <h3>Reject Booking</h3>
                        <textarea
                            rows="4"
                            placeholder="Enter reason for rejection..."
                            value={rejectReason}
                            onChange={(e) => setRejectReason(e.target.value)}
                        />
                        <div className="modal-actions">
                            <button
                                className="btn-cancel"
                                onClick={() => setModal(null)}
                            >
                                Cancel
                            </button>
                            <button
                                className="btn-reject"
                                onClick={handleRejectBooking}
                            >
                                Reject
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
