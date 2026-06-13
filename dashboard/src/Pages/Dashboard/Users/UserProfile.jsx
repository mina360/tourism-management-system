import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import { User } from "../../../Context/UserContext";
import profileImg from '../../../Assets/download.jpg';
import './UserProfile.css';

export default function UserProfile() {
    const { id } = useParams();
    const [userProfile, setUserProfile] = useState(null);
    const [userBookings, setUserBookings] = useState([]);
    const [guiderTrips, setGuiderTrips] = useState([]);
    const [showSection, setShowSection] = useState(false);
    const [activeFilter, setActiveFilter] = useState("All");

    const context = useContext(User);
    const token = context.auth.token;
    const navigate = useNavigate();

    useEffect(() => {
        axios.get(`http://localhost:8000/api/view-user-profile/${id}`, {
            headers: { Accept: "Application/json", Authorization: "Bearer " + token },
        })
        .then(res => setUserProfile(res.data.user_profile))
        .catch(err => console.log(err));
    }, [id, token]);

    const loadSection = () => {
        if (!userProfile) return;

        const role = userProfile.roles?.[0]?.name;

        if (role === "tourist" && userBookings.length === 0) {
            axios.get(`http://localhost:8000/api/user-bookings/${id}`, {
                headers: { Accept: "Application/json", Authorization: "Bearer " + token },
            })
            .then(res => setUserBookings(res.data.userBookings))
            .catch(err => console.log(err));
        }

        if (role === "guider" && guiderTrips.length === 0) {
            axios.get(`http://localhost:8000/api/${id}/view-assigned-trips`, {
                headers: { Accept: "Application/json", Authorization: "Bearer " + token },
            })
            .then(res => setGuiderTrips(res.data.guider_trips))
            .catch(err => console.log(err));
        }

        setShowSection(!showSection);
    };

    // Filter logic for bookings
    const filteredBookings = userBookings.filter(booking => {
        if (activeFilter === "All") return true;
        if (activeFilter === "Paid") return booking.payment_status === "paid";
        return booking.status.toLowerCase() === activeFilter.toLowerCase();
    });

    // Filter logic for trips
    const filteredTrips = guiderTrips.filter(trip => {
        if (activeFilter === "All") return true;
        return trip.status.toLowerCase() === activeFilter.toLowerCase();
    });

    if (!userProfile) return <p>Loading...</p>;

    const role = userProfile.roles?.[0]?.name;
    const isTourist = role === "tourist";
    const isGuider = role === "guider";

    return (
        <div className={`profile-container ${showSection ? 'show-bookings' : ''}`}>
            <div className="profile-section">
                <div className="user-profile-card">
                    <img
                        src={userProfile.image_path 
                            ? `http://127.0.0.1:8000/storage/${userProfile.image_path}` 
                            : profileImg}
                        alt={userProfile.name}
                        className="profile-avatar"
                    />
                    <h2>{userProfile.name}</h2>
                    <p className="email">{userProfile.email}</p>
                    <p className="role">{role || "No Role"}</p>
                    <p className="points">Points: {userProfile.points_balance ?? 0}</p>

                    {(isTourist || isGuider) && (
                        <button className="btn-view-bookings" onClick={loadSection}>
                            {showSection 
                                ? `Hide ${isTourist ? "Bookings" : "Trips"}`
                                : `View ${isTourist ? "Bookings" : "Trips"}`}
                        </button>
                    )}
                </div>

                <div className="user-profile-details">
                    <h3>Details</h3>
                    <p><strong>ID:</strong> {userProfile.id}</p>
                    <p><strong>Phone:</strong> {userProfile.phone_num ?? "N/A"}</p>
                    <p><strong>Passport:</strong> {userProfile.passport_num ?? "N/A"}</p>
                    <p><strong>National ID:</strong> {userProfile.national_num ?? "N/A"}</p>
                    <p><strong>Joined:</strong> {new Date(userProfile.created_at).toLocaleDateString()}</p>
                    <p><strong>Last Updated:</strong> {new Date(userProfile.updated_at).toLocaleDateString()}</p>
                </div>
            </div>

            {showSection && (
                <div className="user-bookings">
                    <div className="bookings-filters">
                        {["All", "Active", "Completed", ...(isTourist ? ["Accepted", "Rejected", "Pending", "Paid"] : [])].map(status => (
                            <div
                                key={status}
                                className={`filter-circle ${activeFilter === status ? "active" : ""}`}
                                onClick={() => setActiveFilter(status)}
                            >
                                {status}
                            </div>
                        ))}
                    </div>

                    {isTourist && (
                        filteredBookings.length === 0 ? (
                            <p>No bookings found.</p>
                        ) : (
                            <div className="bookings-section">
                                <div className="bookings-grid">
                                    {filteredBookings.map(booking => (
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
                                    ))}
                                </div>
                            </div>
                        )
                    )}

                    {isGuider && (
                        filteredTrips.length === 0 ? (
                            <p>No trips assigned.</p>
                        ) : (
                            <div className="bookings-section">
                                <div className="bookings-grid">
                                    {filteredTrips.map(trip => (
                                        <div
                                            key={trip.id}
                                            className="booking-card"
                                            onClick={() => navigate(`/dashboard/trip/${trip.id}/details`)}
                                        >
                                            <p><strong>Trip ID:</strong> {trip.id}</p>
                                            <p><strong>Title:</strong> {trip.title}</p>
                                            <p><strong>Status:</strong> {trip.status}</p>
                                            <p><strong>Duration:</strong> {trip.duration} hours</p>
                                            <p><strong>Price:</strong> Adult ${trip.adult_price} | Child ${trip.child_price}</p>
                                            <p><strong>Capacity:</strong> {trip.capacity}</p>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )
                    )}

                </div>
            )}
        </div>
    );
}
