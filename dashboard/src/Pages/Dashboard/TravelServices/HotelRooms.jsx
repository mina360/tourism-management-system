import axios from "axios";
import { useEffect, useState, useContext } from "react";
import { useParams } from "react-router-dom";
import { User } from "../../../Context/UserContext";
import { useNavigate } from "react-router-dom";
import "./HotelRooms.css";

export default function HotelRooms() {
    const { hotel_id } = useParams();
    const [rooms, setRooms] = useState([]);
    const [filteredRooms, setFilteredRooms] = useState([]);
    const [priceOrder, setPriceOrder] = useState("");
    const navigate = useNavigate();

    const context = useContext(User);
    const token = context.auth.token;

    // Fetch hotel rooms
    useEffect(() => {
        axios
            .get(`http://localhost:8000/api/hotel/${hotel_id}/rooms`, {
                headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
            })
            .then(res => setRooms(res.data.rooms))
            .catch(err => console.error(err));
    }, [hotel_id, token]);

    // Apply filters and sorting
    useEffect(() => {
        let temp = [...rooms];
        if (priceOrder === "asc") temp.sort((a, b) => parseFloat(a.price) - parseFloat(b.price));
        if (priceOrder === "desc") temp.sort((a, b) => parseFloat(b.price) - parseFloat(a.price));
        setFilteredRooms(temp);
    }, [rooms, priceOrder]);

    if (!rooms.length) return <p>Loading rooms...</p>;

    return (
        <div className="rooms-container">
            {/* Back Button */}
            <button className="btn-back" onClick={() => navigate(-1)}>
                ← Back
            </button>
            {/* Filters */}
            <div className="filters">
                <div>
                    <label>Sort by Price: </label>
                    <select value={priceOrder} onChange={(e) => setPriceOrder(e.target.value)}>
                        <option value="">-- None --</option>
                        <option value="asc">Low to High</option>
                        <option value="desc">High to Low</option>
                    </select>
                </div>
            </div>

            {/* Rooms Grid */}
            <div className="rooms-grid">
                {filteredRooms.length === 0 ? (
                    <p>No rooms found.</p>
                ) : filteredRooms.map(room => (
                    <div key={room.id} className="room-card">
                        <div className="room-img-wrapper">
                            <img
                                src={
                                    room.image_path
                                        ? room.image_path.startsWith("http")
                                            ? room.image_path
                                            : `http://127.0.0.1:8000/storage/${room.image_path?.replace(/\\/g, "/")}`
                                        : "/placeholder_room.jpg"
                                }
                                alt={room.type}
                                className="room-img"
                            />
                        </div>
                        <div className="room-content">
                            <h3>{room.type} Room</h3>
                            <p><strong>Price:</strong> ${room.price}</p>
                            <p><strong>Capacity:</strong> {room.capacity} {room.capacity > 1 ? "people" : "person"}</p>
                            {room.description && <p><strong>Description:</strong> {room.description}</p>}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
