import { useContext, useEffect, useState } from "react";
import axios from "axios";
import { User } from "../../../Context/UserContext";
import "./Roles.css";

export default function Roles() {
    const [roles, setRoles] = useState([]);
    const [permissions, setPermissions] = useState([]);
    const [selectedRole, setSelectedRole] = useState(null);
    const [rolePermissions, setRolePermissions] = useState([]);
    const [modal, setModal] = useState(null);
    const [newName, setNewName] = useState("");
    const [selectedPermissions, setSelectedPermissions] = useState([]);

    const context = useContext(User);
    const token = context.auth.token;

    const headers = {
        Accept: "application/json",
        Authorization: `Bearer ${token}`,
    };

    // Fetch roles & permissions
    const fetchData = async () => {
        try {
            const [rolesRes, permsRes] = await Promise.all([
                axios.get("http://localhost:8000/api/roles-permissions/roles", { headers }),
                axios.get("http://localhost:8000/api/roles-permissions/permissions", { headers }),
            ]);
            setRoles(rolesRes.data.roles || []);
            setPermissions(permsRes.data.permissions || []);
        } catch (err) {
            console.error(err);
        }
    };

    useEffect(() => {
        fetchData();
    }, []);

    // Update displayed permissions when selected role changes
    useEffect(() => {
        if (!selectedRole) {
            setRolePermissions(permissions);
            setSelectedPermissions([]);
        } else {
            setRolePermissions(selectedRole.permissions || []);
            setSelectedPermissions(selectedRole.permissions?.map(p => p.name) || []);
        }
    }, [selectedRole, permissions]);

    // Create Role
    const handleCreateRole = async () => {
        if (!newName) return;
        try {
            await axios.post("http://localhost:8000/api/roles-permissions/roles/create", { name: newName }, { headers });
            setNewName("");
            setModal(null);
            await fetchData();
        } catch (err) {
            console.error(err);
        }
    };

    // Assign multiple permissions to role
    const handleAssignPermissions = async () => {
        if (!selectedRole || selectedPermissions.length === 0) return;
        try {
            await axios.post(
                "http://localhost:8000/api/roles-permissions/permissions/assign",
                { role: selectedRole.name, permissions: selectedPermissions },
                { headers }
            );
            setModal(null);
            await fetchData();
        } catch (err) {
            console.error("Assign permissions error:", err.response?.data || err.message);
        }
    };

    // Toggle single permission for a role (assign or remove)
    const handleTogglePermission = async (permName, isChecked) => {
        if (!selectedRole) return;
        try {
            if (isChecked) {
                await axios.post(
                    "http://localhost:8000/api/roles-permissions/permissions/assign",
                    { role: selectedRole.name, permissions: [permName] },
                    { headers }
                );
            } else {
                await axios.post(
                    "http://localhost:8000/api/roles-permissions/permissions/remove",
                    { role: selectedRole.name, permission: permName },
                    { headers }
                );
            }

            await fetchData();

            if (isChecked) {
                setSelectedPermissions([...selectedPermissions, permName]);
            } else {
                setSelectedPermissions(selectedPermissions.filter(name => name !== permName));
            }
        } catch (err) {
            console.error("Toggle permission error:", err.response?.data || err.message);
        }
    };

    return (
        <div className="roles-page">
            {/* Roles Column */}
            <div className="roles-column">
                <div className="column-header">
                    <h2>Roles</h2>
                    <button className="btn-create" onClick={() => setModal("role")}>+ Create Role</button>
                </div>

                <button
                    className={`role-card ${!selectedRole ? "active" : ""}`}
                    onClick={() => setSelectedRole(null)}
                >
                    All Permissions
                </button>

                {roles.map(role => (
                    <div
                        key={role.id}
                        className={`role-card ${selectedRole?.id === role.id ? "active" : ""}`}
                        onClick={() => setSelectedRole(role)}
                    >
                        <div className="role-name">{role.name}</div>
                    </div>
                ))}
            </div>

            {/* Permissions Column */}
            <div className="permissions-column">
                <div className="column-header">
                    <h2>{selectedRole ? `${selectedRole.name} Permissions` : "All Permissions"}</h2>
                    {selectedRole && (
                        <button className="btn-create" onClick={() => setModal("assign")}>+ Assign Permission</button>
                    )}
                </div>

                {rolePermissions.length > 0 ? (
                    rolePermissions.map(permission => (
                        <div key={permission.id} className="permission-card">
                            <div>{permission.name}</div>
                        </div>
                    ))
                ) : (
                    <p>No permissions found.</p>
                )}
            </div>

            {/* Modal */}
            {modal && (
                <div className="modal-backdrop">
                    <div className="modal">
                        {modal === "role" && (
                            <>
                                <h3>Create Role</h3>
                                <input
                                    type="text"
                                    placeholder="Role name"
                                    value={newName}
                                    onChange={e => setNewName(e.target.value)}
                                />
                                <button onClick={handleCreateRole}>Save</button>
                                <button onClick={() => setModal(null)}>Cancel</button>
                            </>
                        )}

                        {modal === "assign" && (
                            <>
                                <h3>Assign Permissions to {selectedRole?.name}</h3>
                                <div className="checkbox-list">
                                    {permissions.map(perm => (
                                        <label key={perm.id}>
                                            <input
                                                type="checkbox"
                                                value={perm.name}
                                                checked={selectedPermissions.includes(perm.name)}
                                                onChange={e => handleTogglePermission(perm.name, e.target.checked)}
                                            />
                                            {perm.name}
                                        </label>
                                    ))}
                                </div>
                                <button onClick={handleAssignPermissions}>Assign Selected</button>
                                <button onClick={() => setModal(null)}>Cancel</button>
                            </>
                        )}
                    </div>
                </div>
            )}
        </div>
    );
}
