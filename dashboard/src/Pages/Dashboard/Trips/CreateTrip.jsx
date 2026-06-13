import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { User } from "../../../Context/UserContext";
import { fetchAddresses, fetchCategories, fetchGuiders, fetchHotels, fetchTypes } from './TripMethods';
import { fetchActivities, addAvailabilityToTrip, addActivityToTrip } from './TripMethods';
import { useNavigate } from "react-router-dom";


export default function CreateTrip () {

    const context = useContext(User)
    const token = context.auth.token
    const navigate = useNavigate();

    const [categories, setCategories] = useState([]);
    const [types, setTypes] = useState([]);
    const [hotels, setHotels] = useState([]);
    const [guiders, setGuiders] = useState([]);
    const [addresses, setAddresses] = useState([]);

    const [imageFile, setImageFile] = useState(null);
    const [title, setTitle] = useState('');
    const [description, setDescription] = useState('');
    const [duration, setDuration] = useState();
    const [adultPrice, setAdultPrice] = useState();
    const [childPrice, setChildPrice] = useState();
    const [status, setStatus] = useState('active');
    
    const [selectedGuider, setSelectedGuider] = useState('');
    const [selectedHotel, setSelectedHotel] = useState('');
    const [selectedType, setSelectedType] = useState('');
    const [selectedCategory, setSelectedCategory] = useState('');
    const [selectedStartAddress, setSelectedStartAddress] = useState('');
    const [selectedEndAddress, setSelectedEndAddress] = useState('');

    const [createdTripId, setCreatedTripId] = useState();

    // * add availability
    const [startDate, setStartDate] = useState('');
    const [endDate, setEndDate] = useState('');
    const [capacity, setCapacity] = useState('');

    // * add activity
    const [allActivities, setAllActivities] = useState([]);
    const [selectedActivityId, setSelectedActivityId] = useState('');
    const [activityType, setActivityType] = useState('');

    useEffect(() => {
        fetchCategories(token)
            .then((res) => setCategories(res))
            .catch(err => console.error("Failed to fetch categories:", err));

        fetchTypes(token)
            .then((res) => setTypes(res))
            .catch(err => console.error("Failed to fetch types:", err));

        fetchHotels(token)
            .then((res) => setHotels(res))
            .catch(err => console.error("Failed to fetch hotels:", err));

        fetchGuiders(token)
            .then((res) => setGuiders(res))
            .catch(err => console.error("Failed to fetch guiders:", err));

        fetchAddresses(token)
            .then((res) => setAddresses(res))
            .catch(err => console.error("Failed to fetch addresses:", err));

        fetchActivities(token)
            .then(res => setAllActivities(res))
            .catch(err => console.error("Failed to fetch activities:", err));

    }, []);

    const syriaAddresses = addresses.filter(addr => addr.location.country === "Syria");

    function createTrip() {
        if (!title || !description || !duration || !selectedGuider || !selectedCategory || !imageFile) {
            alert("Please fill all required fields (title, description, duration, guider, category, image).");
            return;
        }

        const formData = new FormData();
        formData.append("title", title);
        formData.append("description", description);
        formData.append("duration", Number(duration));
        formData.append("adult_price", Number(adultPrice) || 0);
        formData.append("child_price", Number(childPrice) || 0);
        formData.append("capacity", Number(capacity) || 30);
        formData.append("status", status);
        formData.append("start_address_id", selectedStartAddress);
        formData.append("end_address_id", selectedEndAddress);
        formData.append("category_id", selectedCategory);
        formData.append("type_id", selectedType);
        formData.append("hotel_id", selectedHotel);
        formData.append("guider_id", selectedGuider);
        formData.append("image_path", imageFile);

        axios.post(
            "http://127.0.0.1:8000/api/trips/create",
            formData,
            {
                headers: {
                    Accept: "application/json",
                    Authorization: "Bearer " + token,
                    "Content-Type": "multipart/form-data"
                }
            }
        )
        .then(res => {
            alert(res.data.message || "Trip created successfully!");
            setCreatedTripId(res.data.trip?.id);
            navigate("/dashboard/trips"); 
        })
        .catch(err => {
            console.error("Failed to create trip:", err);
            const msg = err.response?.data?.error || err.response?.data?.message || "Unknown server error";
            alert("Failed to create trip: " + msg);
        });
    }

    function addAvailability() {
        addAvailabilityToTrip(createdTripId, {
            start_date: startDate,
            end_date: endDate,
            capacity: capacity
        }, token)
            .then(res => {
                setStartDate('');
                setEndDate('');
                setCapacity('');
            })
            .catch(err => console.error("Failed to add availability:", err));
    }

    function addActivity() {
        if (!selectedActivityId || !activityType) {
            alert("Please select an activity and specify its type.");
            return;
        }

        const activitiesArray = [
            {
            id: selectedActivityId,
            type: activityType
            }
        ];

        addActivityToTrip(createdTripId, activitiesArray, token)
            .then(res => {
                setSelectedActivityId('');
                setActivityType('');
            })
            .catch(err => {
                console.error("Failed to add activity:", err);
            });
    }

    return (

        <div className="trip-detail-container">
            <div className="trip-main">
                <div className="custom-file-upload">
                    <label htmlFor="trip-image"><strong>Trip Image:</strong></label>
                    
                    <div className="file-input-wrapper">
                        <label htmlFor="trip-image" className="file-label">Choose File</label>
                        <span className="file-name">
                            {imageFile ? imageFile.name : 'No file chosen'}
                        </span>
                        <input
                            type="file"
                            id="trip-image"
                            accept="image/*"
                            onChange={(e) => {
                                if (e.target.files[0]) {
                                setImageFile(e.target.files[0]);
                                }
                            }}
                        />
                    </div>

                    {imageFile && (
                        <div style={{ marginTop: "1rem" }}>
                        <img
                            src={URL.createObjectURL(imageFile)}
                            alt="Preview"
                            style={{ width: '100%', maxHeight: '300px', objectFit: 'cover', borderRadius: '8px' }}
                        />
                        </div>
                    )}
                </div>


                <p><strong>Title:</strong>
                <input 
                    type="text"
                    id="trip-title"
                    onChange={(e) => {
                        setTitle(e.target.value)
                    }}
                />
                </p>

                <div className="trip-info">
                    <p><strong>Description:</strong>
                    <input 
                        type="text"
                        id="trip-desc"
                        onChange={(e) => {
                            setDescription(e.target.value)
                        }}
                    />
                    </p>
                    <p><strong>Duration:</strong>
                    <input 
                        type="number"
                        id="trip-duration"
                        onChange={(e) => {
                            setDuration(e.target.value)
                        }}
                    />
                    </p>
                    <p><strong>Adult Price:</strong> 
                    <input 
                        type="number"
                        id="trip-price"
                        onChange={(e) => {
                            setAdultPrice(e.target.value)
                        }}
                    />
                    </p>
                    <p><strong>Child Price:</strong> 
                    <input 
                        type="number"
                        id="trip-price"
                        onChange={(e) => {
                            setChildPrice(e.target.value)
                        }}
                    />
                    </p>

                    <p><strong>Capacity:</strong>
                        <input 
                            type="number"
                            id="trip-capacity"
                            onChange={(e) => setCapacity(e.target.value)}
                        />
                    </p>

                    {/* Start Address - only Syria */}
                    <div className="form-group">
                        <label htmlFor="start" className="label-spaced"><strong>Select Start Address:</strong></label>
                        <select
                            id="start"
                            value={selectedStartAddress}
                            onChange={(e) => setSelectedStartAddress(e.target.value)}
                        >
                            <option value="">-- Select a Start Address --</option>
                            {syriaAddresses.map((address) => (
                                <option key={address.id} value={address.id}>
                                    {address.address}
                                </option>
                            ))}
                        </select>
                    </div>

                    {/* End Address - all addresses */}
                    <div className="form-group">
                        <label htmlFor="end" className="label-spaced"><strong>Select Destination Address:</strong></label>
                        <select
                            id="end"
                            value={selectedEndAddress}
                            onChange={(e) => setSelectedEndAddress(e.target.value)}
                        >
                            <option value="">-- Select an Destination Address --</option>
                            {addresses.map((address) => (
                                <option key={address.id} value={address.id}>
                                    {address.address}
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="form-group">
                        <label htmlFor="category" className="label-spaced"><strong>Select Category:</strong></label>
                        <select
                            id="category"
                            value={selectedCategory}
                            onChange={(e) => setSelectedCategory(e.target.value)}
                        >
                            <option value="">-- Select a Category --</option>
                            {categories.map((category) => (
                            <option key={category.id} value={category.id}>
                                {category.category_name}
                            </option>
                            ))}
                        </select>
                    </div>
                    
                    <div className="form-group">
                        <label htmlFor="type" className="label-spaced"><strong>Select Type:</strong></label>
                        <select
                            id="type"
                            value={selectedType}
                            onChange={(e) => setSelectedType(e.target.value)}
                        >
                            <option value="">-- Select a Type --</option>
                            {types.map((type) => (
                            <option key={type.id} value={type.id}>
                                {type.type}
                            </option>
                            ))}
                        </select>
                    </div>
                    
                    <div className="form-group">
                        <label htmlFor="hotel" className="label-spaced"><strong>Select Hotel:</strong></label>
                        <select
                            id="hotel"
                            value={selectedHotel}
                            onChange={(e) => setSelectedHotel(e.target.value)}
                        >
                            <option value="">-- Select a Hotel --</option>
                            {hotels.map((hotel) => (
                            <option key={hotel.id} value={hotel.id}>
                                {hotel.name}
                            </option>
                            ))}
                        </select>
                    </div>
                    
                    <div className="form-group">
                        <label htmlFor="guider" className="label-spaced"><strong>Select Guider:</strong></label>
                        <select
                            id="guider"
                            value={selectedGuider}
                            onChange={(e) => setSelectedGuider(e.target.value)}
                        >
                            <option value="">-- Select a Guider --</option>
                            {guiders.map((guider) => (
                            <option key={guider.id} value={guider.id}>
                                {guider.name}
                            </option>
                            ))}
                        </select>
                    </div>

                    <p><strong>Status:</strong>
                    <input 
                        type="text"
                        id="trip-status"
                        onChange={(e) => {
                            setStatus(e.target.value)
                        }}
                        value={status}
                    />
                    </p>
                </div>
                <button className="details-button-trips" onClick={createTrip}>Create Trip</button>
            </div>

            <div className="trip-sidebar">
                <div className="sidebar-section">
                    <h3>Add Availability</h3>
                    <input type="datetime-local" value={startDate} onChange={e => setStartDate(e.target.value)} placeholder="Start Date" />
                    <input type="datetime-local" value={endDate} onChange={e => setEndDate(e.target.value)} placeholder="End Date" />
                    <input type="number" value={capacity} onChange={e => setCapacity(e.target.value)}  placeholder="Capacity" />
                    <button onClick={addAvailability} disabled={!createdTripId}>Add Availability</button>
                </div>

                <div className="sidebar-section">
                    <h3>Add Activity</h3>

                    <select value={selectedActivityId} onChange={e => setSelectedActivityId(e.target.value)}>
                        <option value="">-- Select Activity --</option>
                        {allActivities.map(activity => (
                        <option key={activity.id} value={activity.id}>
                            {activity.name}
                        </option>
                        ))}
                    </select>

                    <select
                        value={activityType}
                        onChange={e => setActivityType(e.target.value)}
                    >
                        <option value="">-- Select Type --</option>
                        <option value="essential">Essential</option>
                        <option value="extra">Extra</option>
                    </select>

                    <button onClick={addActivity}>Add Activity</button>
                    </div>
            </div>
        </div>
    );
}