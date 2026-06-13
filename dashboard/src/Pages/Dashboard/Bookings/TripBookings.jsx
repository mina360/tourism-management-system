import axios from "axios";
import { useEffect, useState, useContext } from "react";
import { useNavigate, useParams } from "react-router-dom";
import "./TripBookings.css";
import { User } from "../../../Context/UserContext";

export default function TripBookings() {
    const { id } = useParams(); 
    const [availability, setAvailability] = useState(null);
    const [bookings, setBookings] = useState([]);
    const [activeFilter, setActiveFilter] = useState("All");
    
    const navigate = useNavigate();

    const context = useContext(User);
    const token = context.auth.token;

    useEffect(() => {
            axios.get(`http://localhost:8000/api/availability/${id}/bookings`, {
                headers: {
                    Accept: "application/json",
                    Authorization: "Bearer " + token,
                },
            }) 
            .then((res) => {
            setAvailability(res.data.availability);
            setBookings(res.data.bookings);
        })
        .catch((err) => console.error(err));
    }, [id]);

    if (!availability) return <p>Loading...</p>;

    const filteredBookings = bookings.filter((booking) => {
        if (activeFilter === "All") return true;
        if (activeFilter === "Paid") return booking.payment_status === "paid";
        return booking.status.toLowerCase() === activeFilter.toLowerCase();
    });

    const trip = availability.trip;

    return (
        <div className="availability-container">
        {/* Availability + Trip details card */}
        <div className="availability-header">
        <img
            src={`http://127.0.0.1:8000/storage/${trip.image_path}`}
            alt={trip.title}
            className="trip-bookings-image"
        />
        <div className="trip-details">
            <h2>{trip.title}</h2>
            <p className="trip-desc">{trip.description}</p>

            <div className="trip-info-grid">
            <p><strong>Trip Status:</strong> {trip.status}</p>
            <p><strong>Trip Duration:</strong> {trip.duration} hours</p>
            <p><strong>Adult Price:</strong> ${trip.adult_price}</p>
            <p><strong>Child Price:</strong> ${trip.child_price}</p>

            <p><strong>Availability ID:</strong> {availability.id}</p>
            <p><strong>Availability Status:</strong> {availability.status}</p>
            <p><strong>Capacity:</strong> {availability.capacity}</p>
            <p>
                <strong>Dates:</strong> {new Date(availability.start_date).toLocaleString()} →{" "}
                {new Date(availability.end_date).toLocaleString()}
            </p>
            </div>
        </div>
        </div>

        {/* Filters */}
        <div className="bookings-filters">
            {["All", "Accepted", "Rejected", "Pending", "Paid"].map((status) => (
            <div
                key={status}
                className={`filter-circle ${activeFilter === status ? "active" : ""}`}
                onClick={() => setActiveFilter(status)}
            >
                {status}
            </div>
            ))}
        </div>

        {/* Bookings cards */}
        <div className="bookings-grid">
            {filteredBookings.length === 0 ? (
            <p>No bookings found.</p>
            ) : (
            filteredBookings.map((booking) => (
                <div
                key={booking.id}
                className="booking-card"
                onClick={() => navigate(`/dashboard/bookings/${booking.id}`)}
                >
                <p><strong>Booking ID:</strong> {booking.id}</p>
                <p><strong>Status:</strong> {booking.status}</p>
                <p><strong>Total:</strong> ${booking.total_price}</p>
                <p><strong>Adults:</strong> {booking.adult_num} | <strong>Children:</strong> {booking.child_num}</p>
                <p><strong>Payment:</strong> {booking.payment_status}</p>
                </div>
            ))
            )}
        </div>
        </div>
    );
}
