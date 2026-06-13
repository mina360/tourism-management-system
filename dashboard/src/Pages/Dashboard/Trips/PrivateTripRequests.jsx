import React, { useEffect, useState, useContext } from "react";
import { useParams } from "react-router-dom";
import axios from "axios";
import { User } from "../../../Context/UserContext";
import { useNavigate } from "react-router-dom";
import "./PrivateTripRequests.css";

export default function PrivateTripRequests() {
  const { id } = useParams();
  const [trip, setTrip] = useState(null);
  const [loading, setLoading] = useState(true);

  const context = useContext(User);
  const token = context?.auth?.token;
  const navigate = useNavigate();

  const [showAcceptPopup, setShowAcceptPopup] = useState(false);
  const [showRejectPopup, setShowRejectPopup] = useState(false);

  const [finalPrice, setFinalPrice] = useState('');
  const [finalDate, setFinalDate] = useState('');
  const [notes, setNotes] = useState('');
  const [rejectReason, setRejectReason] = useState('');

  useEffect(() => {
    axios
      .get(`http://127.0.0.1:8000/api/admin/private-trip-request-details/${id}`, {
        headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
      })
      .then(res => {
        setTrip(res.data);
        setLoading(false);
      })
      .catch(err => {
        console.error(err);
        setLoading(false);
      });
  }, [id, token]);

  const handleAccept = () => {
    if (!finalPrice) return alert("Final price is required");
    axios
      .post(
        `http://127.0.0.1:8000/api/admin/private-trip-requests/${trip.id}/accept`,
        { final_price: finalPrice, final_date: finalDate, notes },
        { headers: { Authorization: "Bearer " + token } }
      )
      .then(res => {
        alert(res.data.message);
        setTrip(prev => ({ ...prev, refined_trip: res.data.private_trip, status: 'accepted_by_admin' }));
        setShowAcceptPopup(false);
      })
      .catch(err => console.error(err));
  };

  const handleReject = () => {
    if (!rejectReason) return alert("Reason is required");
    axios
      .post(
        `http://127.0.0.1:8000/api/admin/private-trip-requests/${trip.id}/reject`,
        { reason: rejectReason },
        { headers: { Authorization: "Bearer " + token } }
      )
      .then(res => {
        alert(res.data.message);
        setTrip(prev => ({ ...prev, refined_trip: res.data.private_trip, status: 'rejected_by_admin' }));
        setShowRejectPopup(false);
      })
      .catch(err => console.error(err));
  };

  if (loading) return <p>Loading trip details...</p>;
  if (!trip) return <p>No trip found.</p>;

  return (
    <div className="private-trips-container">
      <button className="btn-back" onClick={() => navigate(-1)}>← Back</button>

      <div className="trip-card">
        <div className="trip-summary">
          <h3>Request #{trip.id}</h3>
          <span className={`status ${trip.status}`}>
            {trip.status.replaceAll("_", " ")}
          </span>
          <p><strong>Date:</strong> {new Date(trip.date).toLocaleString()}</p>
          <p><strong>Duration:</strong> {trip.duration} hrs</p>
          <p><strong>Adults:</strong> {trip.adult_num}</p>
          <p><strong>Children:</strong> {trip.child_num}</p>
          <p><strong>Budget:</strong> {trip.approximate_budget}</p>
          <p><strong>Phone:</strong> {trip.phone_num}</p>
          <p><strong>Services:</strong> {trip.other_services}</p>
          <p><strong>Notes:</strong> {trip.other_notes}</p>
        </div>

        <div className="trip-extra">
          <p><strong>Tourist:</strong> {trip.tourist?.name} ({trip.tourist?.email})</p>
          <p><strong>Guider:</strong> {trip.guider?.name} ({trip.guider?.email})</p>
          <p><strong>Hotel:</strong> {trip.hotel?.name}</p>
        </div>

        <div className="private-activities-section">
          <h4>Activities</h4>
          <div className="private-activities-grid">
            {trip.activities.map((a) => (
              <div key={a.id} className="private-activity-card">
                <img
                  src={a.activity.image_path
                    ? `http://127.0.0.1:8000/storage/${a.activity.image_path}`
                    : "/placeholder.jpg"}
                  alt={a.activity.name}
                />
                <div>
                  <h5>{a.activity.name}</h5>
                  <p>{a.activity.description}</p>
                  <p><strong>Adult:</strong> ${a.activity.adult_price}</p>
                  <p><strong>Child:</strong> ${a.activity.child_price}</p>
                </div>
              </div>
            ))}
          </div>
        </div>

        <div className="participants-section">
          <h4>Participants</h4>
          {trip.participants.map((p) => (
            <p key={p.id}>{p.name} ({p.birth_date})</p>
          ))}
        </div>

        {trip.status === 'pending' && (
          <div className="action-buttons">
            <button className="btn-accept" onClick={() => setShowAcceptPopup(true)}>Accept</button>
            <button className="btn-reject" onClick={() => setShowRejectPopup(true)}>Reject</button>
          </div>
        )}

        {trip.refined_trip && (
          <div className="refined-trip">
            <h4>Refined Trip</h4>
            <p><strong>Final Date:</strong> {trip.refined_trip.final_date}</p>
            <p><strong>Final Price:</strong> {trip.refined_trip.final_price || "N/A"}</p>
            <p><strong>Status:</strong> {trip.refined_trip.status.replaceAll("_", " ")}</p>
            {trip.refined_trip.status === 'rejected_by_admin' && (
              <p><strong>Rejection Reason:</strong> {trip.refined_trip.rejection_reason}</p>
            )}
            <p><strong>Notes:</strong> {trip.refined_trip.notes}</p>
          </div>
        )}
      </div>

      {/* Accept Modal */}
      {showAcceptPopup && (
        <div className="modal-overlay">
          <div className="modal">
            <h4>Accept Request #{trip.id}</h4>
            <div className="form-group">
              <label>Final Price*</label>
              <input type="number" value={finalPrice} onChange={(e) => setFinalPrice(e.target.value)} />
            </div>
            <div className="form-group">
              <label>Final Date</label>
              <input type="datetime-local" value={finalDate} onChange={(e) => setFinalDate(e.target.value)} />
            </div>
            <div className="form-group">
              <label>Notes</label>
              <textarea value={notes} onChange={(e) => setNotes(e.target.value)} />
            </div>
            <div className="modal-buttons">
              <button onClick={() => setShowAcceptPopup(false)}>Cancel</button>
              <button onClick={handleAccept}>Submit</button>
            </div>
          </div>
        </div>
      )}

      {/* Reject Modal */}
      {showRejectPopup && (
        <div className="modal-overlay">
          <div className="modal">
            <h4>Reject Request #{trip.id}</h4>
            <div className="form-group">
              <label>Reason*</label>
              <textarea value={rejectReason} onChange={(e) => setRejectReason(e.target.value)} />
            </div>
            <div className="modal-buttons">
              <button onClick={() => setShowRejectPopup(false)}>Cancel</button>
              <button onClick={handleReject}>Submit</button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
