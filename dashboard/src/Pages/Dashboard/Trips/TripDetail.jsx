import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import { User } from "../../../Context/UserContext";
import './tripDetail.css';
import { fetchActivities, addAvailabilityToTrip, addActivityToTrip } from './TripMethods';

export default function TripDetail() {
    const navigate = useNavigate();
    const { trip_id } = useParams();
    const [tripDetail, setDetail] = useState();

    // add availability
    const [startDate, setStartDate] = useState('');
    const [endDate, setEndDate] = useState('');
    const [capacity, setCapacity] = useState('');

    // add activity
    const [allActivities, setAllActivities] = useState([]);
    const [selectedActivityId, setSelectedActivityId] = useState('');
    const [activityType, setActivityType] = useState('');

    // state for offer
    const [offerTitle, setOfferTitle] = useState('');
    const [offerDiscount, setOfferDiscount] = useState('');
    const [offerStartDate, setOfferStartDate] = useState('');
    const [offerEndDate, setOfferEndDate] = useState('');

    const context = useContext(User);
    const token = context.auth.token;

    function fetchTripDetails() {
        axios.get(`http://localhost:8000/api/trips/trip-details/${trip_id}`, {
            headers: { Accept: "application/json", Authorization: "Bearer " + token }
        })
        .then((res) => setDetail(res.data.trip))
        .catch(err => console.log(err));
    }

    useEffect(() => {
        fetchTripDetails();
        fetchActivities(token)
            .then(setAllActivities)
            .catch(err => console.error("Failed to fetch activities:", err));
    }, [trip_id, token]);

    function addAvailability() {
        addAvailabilityToTrip(trip_id, { start_date: startDate, end_date: endDate, capacity }, token)
            .then(() => {
                setStartDate('');
                setEndDate('');
                setCapacity('');
                fetchTripDetails();
            })
            .catch(err => console.error("Failed to add availability:", err));
    }

    function addActivity() {
        if (!selectedActivityId || !activityType) {
            alert("Please select an activity and specify its type.");
            return;
        }

        const activitiesArray = [{ id: selectedActivityId, type: activityType }];
        addActivityToTrip(trip_id, activitiesArray, token)
            .then(() => {
                setSelectedActivityId('');
                setActivityType('');
                fetchTripDetails();
            })
            .catch(err => console.error("Failed to add activity:", err));
    }

    function addOffer() {
        axios.post(
            `http://localhost:8000/api/offers/trip/${trip_id}/add-offer`,
            {
                title: offerTitle,
                discount_percentage: offerDiscount,
                start_date: offerStartDate,
                end_date: offerEndDate
            },
            {
                headers: { Accept: "application/json", Authorization: "Bearer " + token }
            }
        )
        .then(() => {
            setOfferTitle('');
            setOfferDiscount('');
            setOfferStartDate('');
            setOfferEndDate('');
            fetchTripDetails();
        })
        .catch(err => console.error("Failed to add offer:", err));
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }

    return (
        <div className="trip-detail-container">
            {/* Back Button */}
            {/* <div>
                <button className="btn-back" onClick={() => navigate(-1)}>
                    ← Back
                </button>
                </div> */}
            <div className="trip-main">
                <img src={`http://127.0.0.1:8000/storage/${tripDetail?.image_path}`} alt="Trip" className="trip-image" />
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: '10px' }}>
                    <h1 style={{ margin: 0 }}>{tripDetail?.title}</h1>
                    <button 
                        onClick={() => navigate(`/dashboard/trip/${trip_id}/edit`)} 
                        className="edit-trip-button"
                    >
                        Edit Trip
                    </button>
                </div>
                <p>{tripDetail?.description}</p>

                <div className="trip-info">
                    <p><strong>Duration:</strong> {tripDetail?.duration} hours</p>

                    <p>
                        <strong>Adult Price:</strong>{" "}
                        {tripDetail?.final_adult_price &&
                        !isNaN(Number(tripDetail.final_adult_price)) &&
                        Number(tripDetail.final_adult_price) < Number(tripDetail.adult_price) ? (
                            <>
                            <span style={{ textDecoration: "line-through", color: "red", marginRight: "8px" }}>
                                ${tripDetail.adult_price}
                            </span>
                            <span style={{ fontWeight: "bold", color: "green" }}>
                                ${tripDetail.final_adult_price}
                            </span>{" "}
                            <small style={{ color: "gray" }}>(after offer)</small>
                            </>
                        ) : (
                            <>${tripDetail?.adult_price}</>
                        )}
                    </p>

                    <p>
                        <strong>Child Price:</strong>{" "}
                        {tripDetail?.final_child_price &&
                        !isNaN(Number(tripDetail.final_child_price)) &&
                        Number(tripDetail.final_child_price) < Number(tripDetail.child_price) ? (
                            <>
                            <span style={{ textDecoration: "line-through", color: "red", marginRight: "8px" }}>
                                ${tripDetail.child_price}
                            </span>
                            <span style={{ fontWeight: "bold", color: "green" }}>
                                ${tripDetail.final_child_price}
                            </span>{" "}
                            <small style={{ color: "gray" }}>(after offer)</small>
                            </>
                        ) : (
                            <>${tripDetail?.child_price}</>
                        )}
                    </p>

                    <p><strong>Category:</strong> {tripDetail?.category?.category_name}</p>
                    <p><strong>Type:</strong> {tripDetail?.type?.type}</p>
                    <p><strong>Hotel:</strong> {tripDetail?.hotel?.name}</p>
                    <p><strong>Guider:</strong> {tripDetail?.guider?.name}</p>
                    <p><strong>From:</strong> {tripDetail?.start_address?.address}</p>
                    <p><strong>To:</strong> {tripDetail?.end_address?.address}</p>
                    <p><strong>Status:</strong> {tripDetail?.status}</p>
                </div>

                <div className="trip-availability">
                    <h3>Availabilities</h3>
                    {tripDetail?.availabilities?.map((avail) => (
                        <div key={avail.id} className="availability-item">
                            <p>{formatDate(avail.start_date)} → {formatDate(avail.end_date)}</p>
                            <p><strong>Capacity: </strong>{avail.capacity}</p>
                            <p><strong>Status: </strong>{avail.status}</p>
                            <p><strong>ID: </strong>{avail.id}</p>
                            <button className="bookings-button-trips" onClick={() => navigate(`/dashboard/availability/${avail.id}/bookings`)}>Availability Bookings</button>
                        </div>
                    ))}
                </div>

                <div className="trip-activities">
                    <h3>Activities</h3>
                    {tripDetail?.activities?.map((act) => (
                        <div key={act.id} className="activity-item">
                            <img src={`http://127.0.0.1:8000/storage/${act.image_path ?? tripDetail?.image_path}`} alt={act.name} />
                            <h4>{act.name}</h4>
                            <p>{act.description}</p>
                            <p><strong>Type:</strong> {act.pivot?.activity_type}</p>
                        </div>
                    ))}
                </div>
            </div>

            <div className="trip-detail-sidebar">
                <div className="sidebar-section">
                    <h3>Add Availability</h3>
                    <input type="datetime-local" value={startDate} onChange={e => setStartDate(e.target.value)} />
                    <input type="datetime-local" value={endDate} onChange={e => setEndDate(e.target.value)} />
                    <input type="number" value={capacity} onChange={e => setCapacity(e.target.value)} placeholder="Capacity" />
                    <button onClick={addAvailability}>Add Availability</button>
                </div>

                <div className="sidebar-section">
                    <h3>Add Activity</h3>
                    <select value={selectedActivityId} onChange={e => setSelectedActivityId(e.target.value)}>
                        <option value="">-- Select Activity --</option>
                        {allActivities.map(activity => (
                            <option key={activity.id} value={activity.id}>{activity.name}</option>
                        ))}
                    </select>
                    <select value={activityType} onChange={e => setActivityType(e.target.value)}>
                        <option value="">-- Select Type --</option>
                        <option value="essential">Essential</option>
                        <option value="extra">Extra</option>
                    </select>
                    <button onClick={addActivity}>Add Activity</button>
                </div>

                <div className="sidebar-section">
                    <h3>Add Offer</h3>
                    <input 
                        type="text" 
                        placeholder="Title (Optional)" 
                        value={offerTitle}
                        onChange={(e) => setOfferTitle(e.target.value)}
                    />
                    <input 
                        type="number" 
                        placeholder="Discount %" 
                        value={offerDiscount}
                        onChange={(e) => setOfferDiscount(e.target.value)}
                    />
                    From
                    <input 
                        type="datetime-local"
                        value={offerStartDate}
                        onChange={(e) => setOfferStartDate(e.target.value)}
                    />
                    To
                    <input 
                        type="datetime-local"
                        value={offerEndDate}
                        onChange={(e) => setOfferEndDate(e.target.value)}
                    />
                    <button onClick={addOffer}>Add Offer</button>
                </div>
            </div>
        </div>
    );
}
