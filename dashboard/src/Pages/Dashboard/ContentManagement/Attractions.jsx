import { useContext, useEffect, useState } from "react";
import { User } from "../../../Context/UserContext";
import axios from "axios";
import "./Attractions.css";

export default function Attractions() {
    const [attractions, setAttractions] = useState([]);
    const [cityFilter, setCityFilter] = useState("");
    const [addresses, setAddresses] = useState([]);
    const [countryFilter, setCountryFilter] = useState("");

    const [showModal, setShowModal] = useState(false);
    const [formData, setFormData] = useState({
        attraction_name: "",
        info: "",
        address_id: "",
        image_path: null,
    });

    const context = useContext(User);
    const token = context.auth.token;

    useEffect(() => {
        axios.get("http://127.0.0.1:8000/api/addresses/view-all", {
            headers: { Authorization: "Bearer " + token }
        })
        .then(res => setAddresses(res.data.addresses || []))
        .catch(err => console.error(err));
        }, [token]);

    useEffect(() => {
        axios
        .get("http://127.0.0.1:8000/api/attractions/view-all", {
            headers: { Accept: "application/json", Authorization: "Bearer " + token },
        })
        .then((res) => setAttractions(res.data.attractions || []))
        .catch((err) => console.error(err));
    }, [token]);

    const filteredAttractions = attractions.filter((attr) => {
        const city = attr.address?.location?.city?.toLowerCase() || "";
        const country = attr.address?.location?.country?.toLowerCase() || "";
        return (
            (cityFilter === "" || city.includes(cityFilter.toLowerCase())) &&
            (countryFilter === "" || country.includes(countryFilter.toLowerCase()))
        );
    });

    const handleInputChange = (e) => {
        const { name, value, files } = e.target;
        setFormData((prev) => ({
            ...prev,
            [name]: files ? files[0] : value,
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        const data = new FormData();
        data.append("attraction_name", formData.attraction_name);
        data.append("info", formData.info);
        data.append("address_id", formData.address_id);
        if (formData.image_path) data.append("image_path", formData.image_path);

        try {
            const res = await axios.post(
                "http://127.0.0.1:8000/api/attraction/add",
                data,
                { headers: { Authorization: "Bearer " + token, "Content-Type": "multipart/form-data" } }
            );
            setAttractions((prev) => [...prev, res.data.attraction]);
            setShowModal(false);
            setFormData({ attraction_name: "", info: "", address_id: "", image_path: null });
        } catch (err) {
            console.error(err);
            alert("Failed to create attraction");
        }
    };

    return (
        <div className="attractions-container">

            {/* Filters + Create Button */}
            <div className="filters-bar">
                <select className="filter-dropdown" value={cityFilter} onChange={(e) => setCityFilter(e.target.value)}>
                    <option value="">All Locations</option>
                    {attractions.map((attr) => (
                        <option key={attr.id} value={attr.address?.location?.city || ""}>
                            {attr.address?.location?.city}, {attr.address?.location?.country}
                        </option>
                    ))}
                </select>
                <button className="create-btn" onClick={() => setShowModal(true)}>+ Create Attraction</button>
            </div>

            {/* Attractions Grid */}
            <div className="attractions-grid">
                {filteredAttractions.map((attr) => (
                    <div key={attr.id} className="attraction-card">
                    <div
                        className="card-image-attraction"
                        style={{
                        backgroundImage: attr.image_path
                            ? `url("http://127.0.0.1:8000/storage/${attr.image_path}")` 
                            : `url("https://images.unsplash.com/photo-1517736996303-4eec4a66bb17?ixlib=rb-1.2.1&auto=format&fit=crop&w=1268&q=80")`
                        }}
                    ></div>
                    <div className="card-content-attraction">
                        <h2>{attr.attraction_name}</h2>
                        <p>{attr.info}</p>
                        {attr.address && (
                        <p>
                            {attr.address.address} ({attr.address.location?.city}, {attr.address.location?.country})
                        </p>
                        )}
                    </div>
                    </div>
                ))}
            </div>

            {/* Modal */}
            {showModal && (
            <div className="modal-backdrop">
                <div className="modal">
                <h2>Create Attraction</h2>
                <form onSubmit={handleSubmit} className="modal-form">
                    <div className="modal-content">
                    {/* Left: Image picker */}
                    <div className="modal-image">
                    <label className="image-label">
                        {formData.image_path ? (
                        <img
                            src={URL.createObjectURL(formData.image_path)}
                            alt="Preview"
                            style={{ maxWidth: "100%", maxHeight: "150px", borderRadius: "6px" }}
                        />
                        ) : (
                        "Choose Image"
                        )}
                        <input type="file" name="image_path" onChange={handleInputChange} />
                    </label>
                    </div>

                    {/* Right: Input fields */}
                    <div className="modal-inputs">
                        <input
                            type="text"
                            name="attraction_name"
                            placeholder="Attraction Name"
                            value={formData.attraction_name}
                            onChange={handleInputChange}
                            required
                        />
                        <textarea
                            name="info"
                            placeholder="Info"
                            value={formData.info}
                            onChange={handleInputChange}
                            required
                        />
                        <select
                            name="address_id"
                            value={formData.address_id}
                            onChange={handleInputChange}
                            required
                            >
                            <option value="">Select Address</option>
                            {addresses.map(addr => (
                                <option key={addr.id} value={addr.id}>
                                {addr.address} ({addr.location?.city}, {addr.location?.country})
                                </option>
                            ))}
                        </select>
                    </div>
                    </div>

                    <div className="modal-actions">
                    <button type="submit" className="create-btn">Create</button>
                    <button type="button" className="cancel-btn" onClick={() => setShowModal(false)}>Cancel</button>
                    </div>
                </form>
                </div>
            </div>
            )}

        </div>
    );
}
