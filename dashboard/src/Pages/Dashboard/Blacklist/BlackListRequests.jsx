import axios from "axios";
import { useEffect, useState, useContext } from "react";
import "./BlackListRequests.css";
import { User } from "../../../Context/UserContext";

export default function BlackListRequests() {
    const [requests, setRequests] = useState([]);
    const [runUseEffect, setRun] = useState(0);
    const [blockGlobalMap, setBlockGlobalMap] = useState({});
    const [filter, setFilter] = useState("all"); // pending, accepted, denied, all

    const context = useContext(User);
    const token = context.auth.token;

    useEffect(() => {
        axios
        .get("http://localhost:8000/api/blacklist-requests/viewAll", {
            headers: {
            Accept: "application/json",
            Authorization: "Bearer " + token,
            },
        })
        .then((res) => setRequests(res.data.data))
        .catch((err) => console.log(err));
    }, [runUseEffect, token]);

    if (!requests) return <p>Loading...</p>;

    const filteredRequests = requests.filter((req) =>
        filter === "all" ? true : req.status === filter
    );

    const updateStatus = (id, status, blockGlobally = false) => {
        const body =
        status === "accepted"
            ? { status, block_globally: !!blockGlobally }
            : { status };

        axios
        .put(
            `http://localhost:8000/api/blacklist-requests/request/${id}/change-status`,
            body,
            {
            headers: {
                Accept: "application/json",
                Authorization: "Bearer " + token,
            },
            }
        )
        .then(() => setRun((prev) => prev + 1))
        .catch((err) => console.log(err));
    };

    const handleAccept = (req) => {
        const block = blockGlobalMap[req.id] ?? false;
        updateStatus(req.id, "accepted", block);
    };

    const handleReject = (req) => {
        updateStatus(req.id, "denied");
    };

    const handleRemoveBlock = (id) => {
        axios
        .put(
            `http://localhost:8000/api/blacklist-requests/request/${id}/remove-block`,
            {},
            {
            headers: {
                Accept: "application/json",
                Authorization: "Bearer " + token,
            },
            }
        )
        .then(() => setRun((prev) => prev + 1))
        .catch((err) => console.log(err));
    };

    const formatDateTime = (iso) =>
        new Date(iso).toLocaleString(undefined, {
        year: "numeric",
        month: "short",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
        });

    return (
        <div className="blacklist-container">
            {/* Filter Buttons */}
            <div className="filter-row">
                {["all", "pending", "accepted", "denied"].map((f) => (
                    <button
                        key={f}
                        className={`filter-btn ${filter === f ? "active" : ""}`}
                        onClick={() => setFilter(f)}
                    >
                        {f.charAt(0).toUpperCase() + f.slice(1)}
                    </button>
                ))}
            </div>

            <div className="black-requests-grid">
                {filteredRequests.length === 0 ? (
                    <p>No requests found.</p>
                ) : (
                    filteredRequests.map((req) => (
                        <div key={req.id} className="black-request-card">
                        {/* Top meta row */}
                        <div className="meta-row">
                            <span className="request-id"># {req.id}</span>
                            <span className="request-date">
                            Requested on: {formatDateTime(req.created_at)}
                            </span>
                        </div>

                        {/* Profiles */}
                        <div className="profiles-row">
                            <div className="profile-section">
                            <img
                                src={`http://127.0.0.1:8000/storage/${req.guider.image_path}`}
                                alt={req.guider.name}
                                className="profile-img"
                            />
                            <div>
                                <h3>
                                {req.guider.name}{" "}
                                <span className="role-pill">Guider</span>
                                </h3>
                                <p>{req.guider.email}</p>
                            </div>
                            </div>

                            <div className="profile-section">
                            <img
                                src={`http://127.0.0.1:8000/storage/${req.tourist.image_path}`}
                                alt={req.tourist.name}
                                className="profile-img"
                            />
                            <div>
                                <h3>
                                {req.tourist.name}{" "}
                                <span className="role-pill role-tourist">Tourist</span>
                                </h3>
                                <p>{req.tourist.email}</p>
                            </div>
                            </div>
                        </div>

                        {/* Trip Info */}
                        <div className="trip-section">
                            <img
                            src={`http://127.0.0.1:8000/storage/${req.availability.trip.image_path}`}
                            alt={req.availability.trip.title}
                            className="trip-img"
                            />
                            <div className="trip-details">
                            <h4>{req.availability.trip.title}</h4>
                            <p className="trip-desc">{req.availability.trip.description}</p>
                            <p className="trip-dates">
                                <strong>Dates:</strong> {req.availability.start_date} →{" "}
                                {req.availability.end_date}
                            </p>
                            </div>
                        </div>

                        {/* Request Details */}
                        <div className="details-section">
                            <p>
                            <strong>Reason:</strong> {req.reason}
                            </p>
                            <p>
                            <strong>Notes:</strong> {req.notes}
                            </p>
                            <p>
                            <strong>Status:</strong>{" "}
                            <span className={`status ${req.status}`}>{req.status}</span>
                            </p>
                            <p>
                            <strong>Block Globally:</strong>{" "}
                            {req.block_globally ? "Yes" : "No"}
                            </p>
                        </div>

                        {/* Actions */}
                        {req.status === "pending" && (
                            <div className="actions-row">
                            <label className="block-toggle">
                                <input
                                type="checkbox"
                                checked={blockGlobalMap[req.id] ?? false}
                                onChange={(e) =>
                                    setBlockGlobalMap((m) => ({
                                    ...m,
                                    [req.id]: e.target.checked,
                                    }))
                                }
                                />
                                <span>Block globally</span>
                            </label>

                            <div className="actions-buttons">
                                <button
                                className="accept-btn"
                                onClick={() => handleAccept(req)}
                                >
                                Accept
                                </button>
                                <button
                                className="reject-btn"
                                onClick={() => handleReject(req)}
                                >
                                Reject
                                </button>
                            </div>
                            </div>
                        )}

                        {req.status === "accepted" && (
                            <div className="actions-row">
                            <button
                                className="remove-btn"
                                onClick={() => handleRemoveBlock(req.id)}
                            >
                                Remove Block
                            </button>
                            </div>
                        )}
                        </div>
                    ))
                )}
            </div>
        </div>
    );
}
