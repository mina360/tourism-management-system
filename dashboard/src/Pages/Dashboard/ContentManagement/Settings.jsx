import axios from "axios";
import { useEffect, useState, useContext } from "react";
import { User } from "../../../Context/UserContext";
import "./Settings.css";

export default function Settings() {
    const [settings, setSettings] = useState([]);
    const context = useContext(User);
    const token = context.auth.token;

    useEffect(() => {
        axios
            .get("http://localhost:8000/api/settings/view-all-settings", {
                headers: {
                    Accept: "application/json",
                    Authorization: "Bearer " + token,
                },
            })
            .then((res) => setSettings(res.data.settings))
            .catch((err) => console.log(err));
    }, [token]);

    const handleChange = (id, newValue) => {
        setSettings((prev) =>
            prev.map((s) => (s.id === id ? { ...s, value: newValue } : s))
        );
    };

    const handleSave = (setting) => {
        axios
            .post(
                `http://localhost:8000/api/settings/${setting.id}/edit-setting`,
                { value: setting.value },
                {
                    headers: {
                        Accept: "application/json",
                        Authorization: "Bearer " + token,
                    },
                }
            )
            .then(() => alert("Setting updated successfully"))
            .catch((err) => console.log(err));
    };

    return (
        <div className="settings-container">
            <table className="settings-table">
                <thead>
                    <tr>
                        <th>Key</th>
                        <th>Value</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {settings.map((s) => (
                        <tr key={s.id}>
                            <td>{s.key}</td>
                            <td>
                                <input
                                    type="text"
                                    value={s.value}
                                    onChange={(e) =>
                                        handleChange(s.id, e.target.value)
                                    }
                                />
                            </td>
                            <td>{s.description}</td>
                            <td>
                                <button
                                    className="save-btn"
                                    onClick={() => handleSave(s)}
                                >
                                    Save
                                </button>
                            </td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}
