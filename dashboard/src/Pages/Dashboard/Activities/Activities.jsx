import axios from "axios";
import { useEffect, useState, useContext } from "react";
import { User } from "../../../Context/UserContext";
import "./Activities.css";

export default function Activities() {
    const [activities, setActivities] = useState([]);
    const [filteredActivities, setFilteredActivities] = useState([]);
    const [priceOrder, setPriceOrder] = useState("");
    const [locationFilter, setLocationFilter] = useState("");
    const [selectedActivity, setSelectedActivity] = useState(null);
    const [editForm, setEditForm] = useState({});
    const [addresses, setAddresses] = useState([]);
    const [attractions, setAttractions] = useState([]);

    const context = useContext(User);
    const token = context.auth.token;

    // Fetch addresses & attractions
    useEffect(() => {
        axios.get("http://localhost:8000/api/addresses/view-all", {
            headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
        }).then(res => setAddresses(res.data.addresses))
            .catch(err => console.error(err));

        axios.get("http://localhost:8000/api/attractions/view-all", {
            headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
        }).then(res => setAttractions(res.data.attractions))
            .catch(err => console.error(err));
    }, [token]);

    // Fetch activities
    useEffect(() => {
        axios.get("http://localhost:8000/api/activities/view-all", {
            headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
        }).then(res => setActivities(res.data.activities))
            .catch(err => console.log(err));
    }, [token]);

    // Safely get list of cities for filter dropdown
    const cities = [
        ...new Set(
            activities
                .map(act => act.address?.location?.city)
                .filter(Boolean)
        )
    ];

    // Apply filters and sorting
    useEffect(() => {
        let temp = [...activities];
        if (locationFilter) temp = temp.filter(act => act.address?.location?.city === locationFilter);
        if (priceOrder === "asc") temp.sort((a, b) => a.adult_price - b.adult_price);
        if (priceOrder === "desc") temp.sort((a, b) => b.adult_price - a.adult_price);
        setFilteredActivities(temp);
    }, [activities, priceOrder, locationFilter]);

    if (!activities.length) return <p>Loading...</p>;

    // Handle form change
    const handleChange = (e) => {
        const { name, value, files } = e.target;
        if (files) setEditForm(prev => ({ ...prev, [name]: files[0] }));
        else setEditForm(prev => ({ ...prev, [name]: value }));
    };

    // Submit edit
    const handleEditSubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData();
        Object.entries(editForm).forEach(([key, val]) => formData.append(key, val));

        try {
            const res = await axios.post(
                `http://localhost:8000/api/activity/${selectedActivity.id}/edit-activity`,
                formData,
                { headers: { Authorization: "Bearer " + token, "Content-Type": "multipart/form-data" } }
            );
            alert(res.data.message);
            setActivities(prev => prev.map(a => a.id === res.data.activity.id ? res.data.activity : a));
            setSelectedActivity(null);
        } catch (err) {
            console.error(err);
            alert("Failed to update activity");
        }
    };

    // Submit create
    const handleCreateSubmit = async (e) => {
        e.preventDefault();
        const formData = new FormData();
        Object.entries(editForm).forEach(([key, val]) => formData.append(key, val));

        try {
            const res = await axios.post(
                `http://localhost:8000/api/activity/add-activity`,
                formData,
                { headers: { Authorization: "Bearer " + token, "Content-Type": "multipart/form-data" } }
            );
            alert(res.data.message);
            setActivities(prev => [...prev, res.data.activity]);
            setSelectedActivity(null);
        } catch (err) {
            console.error(err);
            alert("Failed to create activity");
        }
    };

    return (
        <div className="activities-container">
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

                <div>
                    <label>Filter by City: </label>
                    <select value={locationFilter} onChange={(e) => setLocationFilter(e.target.value)}>
                        <option value="">All Cities</option>
                        {cities.map(city => <option key={city} value={city}>{city}</option>)}
                    </select>
                </div>

                <button
                    className="create-activity-btn"
                    onClick={() => {
                        setSelectedActivity({}); // empty for new
                        setEditForm({
                            name: "", description: "", duration: "",
                            adult_price: "", child_price: "",
                            attraction_id: "", address_id: "", image_path: null
                        });
                    }}
                >
                    + Create Activity
                </button>
            </div>

            {/* Activities Grid */}
            <div className="activities-grid">
                {filteredActivities.length === 0 ? (
                    <p>No activities found.</p>
                ) : filteredActivities.map(activity => (
                    <div
                        key={activity.id}
                        className="activity-card"
                        onClick={() => {
                            setSelectedActivity(activity);
                            setEditForm({
                                name: activity.name || "",
                                description: activity.description || "",
                                duration: activity.duration || "",
                                adult_price: activity.adult_price || "",
                                child_price: activity.child_price || "",
                                attraction_id: activity.attraction?.id || "",
                                address_id: activity.address?.id || "",
                                image_path: null
                            });
                        }}
                        style={{ cursor: "pointer" }}
                    >
                        <div className="activity-img-wrapper">
                            <img
                                src={activity.image_path ? `http://127.0.0.1:8000/storage/${activity.image_path}` : "/placeholder.jpg"}
                                alt={activity.name || "Activity"}
                                className="activity-img"
                            />
                        </div>
                        <div className="activity-content">
                            <h3>{activity.name}</h3>
                            <p className="desc">{activity.description}</p>
                            <div className="info">
                                <p><strong>Attraction:</strong> {activity.attraction?.attraction_name || "N/A"}</p>
                                <p><strong>Address:</strong> {activity.address?.address || "N/A"}</p>
                                <p><strong>Location:</strong> {activity.address?.location?.city || "Unknown"}, {activity.address?.location?.country || "Unknown"}</p>
                                <p><strong>Adult Price:</strong> ${activity.adult_price || 0}</p>
                                <p><strong>Child Price:</strong> ${activity.child_price || 0}</p>
                                <p><strong>Duration:</strong> {activity.duration || 0} hrs</p>
                            </div>
                        </div>
                    </div>
                ))}
            </div>

            {/* Modal */}
            {selectedActivity && (
                <div className="modal-overlay">
                    <div className="modal">
                        <div className="modal-content">
                            {/* Left: Image */}
                            <div className="modal-left">
                                <img
                                    src={
                                        editForm.image_path
                                            ? URL.createObjectURL(editForm.image_path)
                                            : selectedActivity.image_path
                                                ? `http://127.0.0.1:8000/storage/${selectedActivity.image_path}`
                                                : "/placeholder.jpg"
                                    }
                                    alt="Activity"
                                    className="image-preview"
                                />
                                <label className="choose-image-btn">
                                    Choose Image
                                    <input type="file" name="image_path" onChange={handleChange} accept="image/*" />
                                </label>
                            </div>

                            {/* Right: Form */}
                            <div className="modal-right">
                                <form onSubmit={selectedActivity?.id ? handleEditSubmit : handleCreateSubmit}>
                                    <div className="form-group">
                                        {/* <label>Name:</label> */}
                                        <input type="text" name="name" value={editForm.name} placeholder="Title" onChange={handleChange} />
                                    </div>

                                    <div className="form-group">
                                        {/* <label>Description:</label> */}
                                        <textarea name="description" value={editForm.description} placeholder="Description" onChange={handleChange}></textarea>
                                    </div>

                                    <div className="form-group">
                                        {/* <label>Address:</label> */}
                                        <select name="address_id" value={editForm.address_id} onChange={handleChange}>
                                            <option value="">Select Address</option>
                                            {addresses.map(a => (
                                                <option key={a.id} value={a.id}>
                                                    {a.address} ({a.location?.city || "Unknown"}, {a.location?.country || "Unknown"})
                                                </option>
                                            ))}
                                        </select>
                                    </div>

                                    <div className="form-group">
                                        {/* <label>Attraction:</label> */}
                                        <select name="attraction_id" value={editForm.attraction_id} onChange={handleChange}>
                                            <option value="">Select Attraction</option>
                                            {attractions.map(a => (
                                                <option key={a.id} value={a.id}>{a.attraction_name}</option>
                                            ))}
                                        </select>
                                    </div>

                                    <div className="form-row">
                                        <div className="form-group small">
                                            {/* <label>Adult Price:</label> */}
                                            <input type="number" name="adult_price" value={editForm.adult_price} placeholder="Adult Price" onChange={handleChange} />
                                        </div>
                                        <div className="form-group small">
                                            {/* <label>Child Price:</label> */}
                                            <input type="number" name="child_price" value={editForm.child_price} placeholder="Child Price" onChange={handleChange} />
                                        </div>
                                        <div className="form-group small">
                                            {/* <label>Duration(hrs):</label> */}
                                            <input type="number" name="duration" value={editForm.duration} placeholder="Duration" onChange={handleChange} />
                                        </div>
                                    </div>

                                    <div className="modal-buttons">
                                        <button type="submit">{selectedActivity?.id ? "Save" : "Create"}</button>
                                        <button type="button" onClick={() => setSelectedActivity(null)}>Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
