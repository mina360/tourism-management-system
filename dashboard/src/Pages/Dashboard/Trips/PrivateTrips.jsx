import { useEffect, useState, useContext, useMemo } from "react";
import { useNavigate } from "react-router-dom";
import axios from "axios";
import { User } from "../../../Context/UserContext";
import "./PrivateTrips.css";

export default function PrivateTrips() {
    const [requests, setRequests] = useState([]);
    const [loading, setLoading] = useState(true);
    const [statusFilter, setStatusFilter] = useState("all");
    const [guiderFilter, setGuiderFilter] = useState("all");

    const context = useContext(User);
    const token = context?.auth?.token;
    const navigate = useNavigate();

    useEffect(() => {
        axios
            .get("http://127.0.0.1:8000/api/admin/private-trip-requests-card", {
                headers: {
                    Accept: "application/json",
                    Authorization: "Bearer " + token,
                },
            })
            .then((res) => {
                setRequests(res.data);
                setLoading(false);
            })
            .catch((err) => {
                console.error("Error fetching private trip requests:", err);
                setLoading(false);
            });
    }, [token]);

    // Compute unique guiders from the requests whenever requests change
    const guiders = useMemo(() => {
        return Array.from(
            new Set(
                requests
                    .filter(r => r.guider && r.guider.name)
                    .map(r => r.guider.name)
            )
        );
    }, [requests]);

    // Apply filters
    const filteredRequests = requests.filter(req => {
        const statusMatch = statusFilter === "all" || req.status === statusFilter;
        const guiderMatch = guiderFilter === "all" || req.guider?.name === guiderFilter;
        return statusMatch && guiderMatch;
    });

    if (loading) return <p>Loading requests...</p>;

    return (
        <div className="private-trips-container">
            {/* Filters */}
            <div className="filters" style={{ marginBottom: "20px", display: "flex", gap: "10px" }}>
                <select value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)}>
                    <option value="all">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="accepted_by_admin">Accepted by Admin</option>
                    <option value="denied">Denied</option>
                </select>

                <select value={guiderFilter} onChange={(e) => setGuiderFilter(e.target.value)}>
                    <option value="all">All Guiders</option>
                    {guiders.map((g, i) => (
                        <option key={i} value={g}>{g}</option>
                    ))}
                </select>
            </div>

            {filteredRequests.length === 0 && <p className="empty-msg">No requests available</p>}

            {filteredRequests.map((req) => (
                <div
                    key={req.id}
                    className="trip-card"
                    onClick={() => navigate(`/dashboard/private-trips/${req.id}`)}
                    style={{ cursor: "pointer" }}
                >
                    <div className="trip-summary">
                        <h3>Request #{req.id}</h3>
                        <span className={`status ${req.status}`}>
                            {req.status.replaceAll("_", " ")}
                        </span>
                        <p><strong>Date:</strong> {new Date(req.date).toLocaleDateString()}</p>
                        <p><strong>Budget:</strong> {req.approximate_budget}</p>
                        <p><strong>Duration:</strong> {req.duration} hrs</p>
                        <p><strong>Guider:</strong> {req.guider?.name || "N/A"}</p>
                    </div>
                </div>
            ))}
        </div>
    );
}
