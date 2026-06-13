import axios from "axios";
import { useEffect, useState, useContext } from "react";
import { User } from "../../../Context/UserContext";
import { useNavigate } from "react-router-dom";
import "./Hotels.css";

export default function Hotels() {
    const [hotels, setHotels] = useState([]);
    const [filteredHotels, setFilteredHotels] = useState([]);
    const [addresses, setAddresses] = useState([]);
    const [selectedAddress, setSelectedAddress] = useState("");
    const context = useContext(User);
    const token = context.auth.token;
    const navigate = useNavigate(); 

    useEffect(() => {
        axios
            .get("http://localhost:8000/api/hotels/all-hotels", {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: "application/json",
                },
            })
            .then((res) => {
                setHotels(res.data.hotels);
                setFilteredHotels(res.data.hotels);
                // Extract unique addresses for the filter
                const uniqueAddresses = [
                    ...new Set(res.data.hotels.map(h => h.address?.address).filter(Boolean))
                ];
                setAddresses(uniqueAddresses);
            })
            .catch((err) => console.error(err));
    }, [token]);

    // Handle address filter change
    const handleFilterChange = (e) => {
        const value = e.target.value;
        setSelectedAddress(value);

        if (!value) {
            setFilteredHotels(hotels);
        } else {
            setFilteredHotels(hotels.filter(h => h.address?.address === value));
        }
    };

    if (!hotels.length) return <p>Loading hotels...</p>;

    return (
        <div className="hotels-container">
            {/* Filter dropdown */}
            <div className="filters">
                <div>
                    <label>Filter by Address:</label>
                    <select value={selectedAddress} onChange={handleFilterChange}>
                        <option value="">All</option>
                        {addresses.map((addr, i) => (
                            <option key={i} value={addr}>{addr}</option>
                        ))}
                    </select>
                </div>
            </div>

            <div className="hotels-grid">
                {filteredHotels.map((hotel) => (
                    <div key={hotel.id} className="hotel-card">
                        <div className="hotel-img-wrapper">
                            <img
                                src={
                                    hotel.image_path
                                        ? hotel.image_path.startsWith("http")
                                            ? hotel.image_path
                                            : `http://127.0.0.1:8000/storage/${hotel.image_path.replace(/\\/g, "/")}`
                                        : "/placeholder.jpg"
                                }
                                alt={hotel.name}
                                className="hotel-img"
                                onClick={() => navigate(`/dashboard/hotel/${hotel.id}/rooms`)}
                            />
                        </div>
                        <div className="hotel-content">
                            <h3>{hotel.name}</h3>
                            <p><strong>Address:</strong> {hotel.address?.address}</p>
                            <p><strong>Website:</strong> <a href={hotel.website} target="_blank" rel="noopener noreferrer">{hotel.website}</a></p>
                            <p><strong>Contact:</strong> {hotel.contact_num}</p>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
