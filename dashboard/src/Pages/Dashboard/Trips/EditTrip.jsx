import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { User } from "../../../Context/UserContext";
import { fetchAddresses, fetchCategories, fetchGuiders, fetchHotels, fetchTypes, fetchActivities, addAvailabilityToTrip, addActivityToTrip } from './TripMethods';
import { useParams, useNavigate } from "react-router-dom";

export default function EditTrip() {
    const { trip_id } = useParams();
    const navigate = useNavigate();
    const context = useContext(User);
    const token = context.auth.token;

    const [imageFile, setImageFile] = useState(null);
    const [existingImage, setExistingImage] = useState('');

    const [title, setTitle] = useState('');
    const [description, setDescription] = useState('');
    const [duration, setDuration] = useState('');
    const [adultPrice, setAdultPrice] = useState('');
    const [childPrice, setChildPrice] = useState('');
    const [status, setStatus] = useState('active');

    const [selectedStartAddress, setSelectedStartAddress] = useState('');
    const [selectedEndAddress, setSelectedEndAddress] = useState('');
    const [selectedCategory, setSelectedCategory] = useState('');
    const [selectedType, setSelectedType] = useState('');
    const [selectedHotel, setSelectedHotel] = useState('');
    const [selectedGuider, setSelectedGuider] = useState('');

    const [categories, setCategories] = useState([]);
    const [types, setTypes] = useState([]);
    const [hotels, setHotels] = useState([]);
    const [guiders, setGuiders] = useState([]);
    const [addresses, setAddresses] = useState([]);
    const [allActivities, setAllActivities] = useState([]);

    // const [startDate, setStartDate] = useState('');
    // const [endDate, setEndDate] = useState('');
    // const [capacity, setCapacity] = useState('');

    // const [selectedActivityId, setSelectedActivityId] = useState('');
    // const [activityType, setActivityType] = useState('');

    useEffect(() => {
        fetchCategories(token).then(setCategories);
        fetchTypes(token).then(setTypes);
        fetchHotels(token).then(setHotels);
        fetchGuiders(token).then(setGuiders);
        fetchAddresses(token).then(setAddresses);
        fetchActivities(token).then(setAllActivities);

        axios.get(`http://localhost:8000/api/trips/trip-details/${trip_id}`, {
            headers: { Authorization: "Bearer " + token }
        }).then(res => {
            const trip = res.data.trip;
            setTitle(trip.title);
            setDescription(trip.description);
            setDuration(trip.duration);
            setAdultPrice(trip.adult_price);
            setChildPrice(trip.child_price);
            setStatus(trip.status);
            setSelectedStartAddress(trip.start_address_id);
            setSelectedEndAddress(trip.end_address_id);
            setSelectedCategory(trip.category_id);
            setSelectedType(trip.type_id);
            setSelectedHotel(trip.hotel_id);
            setSelectedGuider(trip.guider_id);
            setExistingImage(trip.image_path);
        });
    }, [trip_id]);

    function updateTrip() {
        const formData = new FormData();
        formData.append("title", title);
        formData.append("description", description);
        formData.append("duration", duration);
        formData.append("adult_price", adultPrice);
        formData.append("child_price", childPrice);
        formData.append("status", status);
        formData.append("start_address_id", selectedStartAddress);
        formData.append("end_address_id", selectedEndAddress);
        formData.append("category_id", selectedCategory);
        formData.append("type_id", selectedType);
        formData.append("hotel_id", selectedHotel);
        formData.append("guider_id", selectedGuider);
        if (imageFile) formData.append("image_path", imageFile);

        axios.post(`http://localhost:8000/api/trips/${trip_id}/edit`, formData, {
            headers: {
                Authorization: "Bearer " + token,
                "Content-Type": "multipart/form-data"
            }
        })
        .then(() => navigate(`/dashboard/trip/${trip_id}`))
        .catch(err => console.error("Failed to update trip:", err));
    }

    // function addAvailability() {
    //     addAvailabilityToTrip(trip_id, { start_date: startDate, end_date: endDate, capacity }, token)
    //         .then(() => { setStartDate(''); setEndDate(''); setCapacity(''); });
    // }

    // function addActivity() {
    //     if (!selectedActivityId || !activityType) return;
    //     const activitiesArray = [{ id: selectedActivityId, type: activityType }];
    //     addActivityToTrip(trip_id, activitiesArray, token)
    //         .then(() => { setSelectedActivityId(''); setActivityType(''); });
    // }

    return (
        <div className="trip-detail-container">
            <div className="trip-main">
                <div className="custom-file-upload">
                    <label><strong>Trip Image:</strong></label>
                    <div className="file-input-wrapper">
                        <label htmlFor="trip-image" className="file-label">Choose File</label>
                        <span className="file-name">{imageFile ? imageFile.name : 'No file chosen'}</span>
                        <input
                            type="file" id="trip-image" accept="image/*"
                            onChange={(e) => setImageFile(e.target.files[0])}
                        />
                    </div>
                    {imageFile && <img src={URL.createObjectURL(imageFile)} alt="Preview" style={{ marginTop: 10, width: '100%', maxHeight: 300, objectFit: 'cover' }} />}
                    {!imageFile && existingImage && <img src={`http://127.0.0.1:8000/storage/${existingImage}`} alt="Current" style={{ marginTop: 10, width: '100%', maxHeight: 300, objectFit: 'cover' }} />}
                </div>

                <h1>Edit Trip</h1>
                <input type="text" value={title} onChange={(e) => setTitle(e.target.value)} placeholder="Title" />
                <input type="text" value={description} onChange={(e) => setDescription(e.target.value)} placeholder="Description" />
                <input type="number" value={duration} onChange={(e) => setDuration(e.target.value)} placeholder="Duration" />
                <input type="number" value={adultPrice} onChange={(e) => setAdultPrice(e.target.value)} placeholder="Adult Price" />
                <input type="number" value={childPrice} onChange={(e) => setChildPrice(e.target.value)} placeholder="Child Price" />
                <input type="text" value={status} onChange={(e) => setStatus(e.target.value)} placeholder="Status" />

                <select style={{ marginBottom: '1rem' }} value={selectedStartAddress} onChange={(e) => setSelectedStartAddress(e.target.value)}>
                    <option value="">-- Select Start Address --</option>
                    {addresses.map(addr => <option key={addr.id} value={addr.id}>{addr.address}</option>)}
                </select>
                <select style={{ marginBottom: '1rem' }} value={selectedEndAddress} onChange={(e) => setSelectedEndAddress(e.target.value)}>
                    <option value="">-- Select End Address --</option>
                    {addresses.map(addr => <option key={addr.id} value={addr.id}>{addr.address}</option>)}
                </select>
                <select style={{ marginBottom: '1rem' }} value={selectedCategory} onChange={(e) => setSelectedCategory(e.target.value)}>
                    <option value="">-- Select Category --</option>
                    {categories.map(cat => <option key={cat.id} value={cat.id}>{cat.category_name}</option>)}
                </select>
                <select style={{ marginBottom: '1rem' }} value={selectedType} onChange={(e) => setSelectedType(e.target.value)}>
                    <option value="">-- Select Type --</option>
                    {types.map(t => <option key={t.id} value={t.id}>{t.type}</option>)}
                </select>
                <select style={{ marginBottom: '1rem' }} value={selectedHotel} onChange={(e) => setSelectedHotel(e.target.value)}>
                    <option value="">-- Select Hotel --</option>
                    {hotels.map(h => <option key={h.id} value={h.id}>{h.name}</option>)}
                </select>
                <select style={{ marginBottom: '1rem' }} value={selectedGuider} onChange={(e) => setSelectedGuider(e.target.value)}>
                    <option value="">-- Select Guider --</option>
                    {guiders.map(g => <option key={g.id} value={g.id}>{g.name}</option>)}
                </select>

                <button className="details-button-trips" onClick={updateTrip}>Update Trip</button>
            </div>

            {/* <div className="trip-sidebar">
                <h3>Add Availability</h3>
                <input type="datetime-local" value={startDate} onChange={e => setStartDate(e.target.value)} />
                <input type="datetime-local" value={endDate} onChange={e => setEndDate(e.target.value)} />
                <input type="number" value={capacity} onChange={e => setCapacity(e.target.value)} placeholder="Capacity" />
                <button className="details-button-trips" onClick={addAvailability}>Add Availability</button>

                <h3>Add Activity</h3>
                <select value={selectedActivityId} onChange={e => setSelectedActivityId(e.target.value)}>
                    <option value="">-- Select Activity --</option>
                    {allActivities.map(a => <option key={a.id} value={a.id}>{a.name}</option>)}
                </select>
                <input type="text" value={activityType} onChange={e => setActivityType(e.target.value)} placeholder="Type (e.g. extra)" />
                <button className="details-button-trips" onClick={addActivity}>Add Activity</button>
            </div> */}
        </div>
    );
}
