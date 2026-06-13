import { useContext, useEffect, useState } from "react";
import { User } from "../../../Context/UserContext";
import axios from "axios";
import './trips.css';
import { useNavigate } from "react-router-dom";

export default function Trips() {

    const navigate = useNavigate();

    const [trips, setTrips] = useState();
    const [runUseEffect, setRun] = useState(0);

    const context = useContext(User);
    const token = context.auth.token;

    useEffect(() => {
        axios.get("http://localhost:8000/api/trips/all-trips", {
            headers: {
                Accept: "Application/json",
                Authorization: "Bearer " + token,
            }
        })
        .then((data) => setTrips(data.data))
        .catch(err => console.log(err))
    }, [runUseEffect]);

    function deleteTrip(trip_id) {
        axios.post(`http://localhost:8000/api/trips/delete/${trip_id}`, null, {
            headers: {
                Accept: "application/json",
                Authorization: "Bearer " + token,
            }
        })
        .then((res) => {
            setRun(prev => prev + 1);
        })
        .catch((err) => console.log(err))
    }

    const viewTrips = trips?.trips.map((trip) => (
        <div className="card-trips" key={trip.id}>
            <div 
                className="card-image-trips"
                style={{ 
                    backgroundImage: trip.image_path 
                    ? `url("http://127.0.0.1:8000/storage/${trip.image_path}")` 
                    : `url("https://images.unsplash.com/photo-1517736996303-4eec4a66bb17?ixlib=rb-1.2.1&auto=format&fit=crop&w=1268&q=80")`
                }}>
            </div>
            <div className="card-content-trips">
                <h2>{trip.title}</h2>
                <p>{trip.description}</p>
                <p className="price-trips">
                    Price:{" "}
                    {trip.final_adult_price &&
                    !isNaN(Number(trip.final_adult_price)) &&
                    Number(trip.final_adult_price) < Number(trip.adult_price) ? (
                        <>
                        <span
                            style={{
                            textDecoration: "line-through",
                            color: "red",
                            marginRight: "8px"
                            }}
                        >
                            ${trip.adult_price}
                        </span>
                        <span style={{ fontWeight: "bold", color: "green" }}>
                            ${trip.final_adult_price}
                        </span>{" "}
                        <small style={{ color: "gray" }}>(after offer)</small>
                        </>
                    ) : (
                        <strong>${trip.adult_price} per person</strong>
                    )}
                </p>
                <button className="details-button-trips" onClick={() => navigate(`/dashboard/trip/${trip.id}/details`)}>Details</button>
                <button className="delete-button-trips" onClick={() => deleteTrip(trip.id)}>Delete</button>
            </div>
        </div>
    ));

    return (
        <div className="container-trips">
            {viewTrips}
        </div>
    );
}