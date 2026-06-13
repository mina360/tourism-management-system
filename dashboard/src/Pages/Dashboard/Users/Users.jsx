import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { User } from "../../../Context/UserContext";
import profileImg from '../../../Assets/download.jpg';
import './Users.css'

export default function Users() {
  const [users, setUsers] = useState([]);
  const [roles, setRoles] = useState([]); // store all roles
  const [runUseEffect, setRun] = useState(0);
  const [roleFilter, setRoleFilter] = useState("");

  const context = useContext(User);
  const token = context.auth.token;
  const navigate = useNavigate();

  useEffect(() => {
    // Fetch users
    axios.get("http://localhost:8000/api/view-all-users", {
      headers: { Accept: "application/json", Authorization: "Bearer " + token },
    })
    .then((res) => setUsers(res.data))
    .catch(err => console.log(err));

    // Fetch roles dynamically
    axios.get("http://localhost:8000/api/roles-permissions/roles", {
      headers: { Accept: "application/json", Authorization: "Bearer " + token },
    })
    .then((res) => setRoles(res.data.roles || []))
    .catch(err => console.log(err));
  }, [runUseEffect, token]);

  const handleDelete = (userId) => {
    if (!window.confirm("Are you sure you want to delete this user?")) return;

    axios.post(`http://localhost:8000/api/delete-user/${userId}`, {}, {
      headers: { Accept: "application/json", Authorization: "Bearer " + token },
    })
    .then((res) => {
      alert(res.data.message);
      setRun(prev => prev + 1);
    })
    .catch((err) => {
      console.error(err);
      alert("Failed to delete user");
    });
  };

  // Filter users based on selected role
  const filteredUsers = users.all_users?.filter(user => 
    roleFilter === "" || user.roles?.some(r => r.name === roleFilter)
  );

  const renderUsers = filteredUsers?.map((user) => {
    const userRoles = user.roles?.map(r => r.name) || [];
    const isAdmin = userRoles.includes("admin");

    return (
      <div className="row-card" key={user.id}>
        <div className="profile">
          <img
            src={user.image_path 
              ? `http://127.0.0.1:8000/storage/${user.image_path}`
              : profileImg}
            alt={user.name}
          />
          <div className="info">
            <div className="title">{user.name}</div>
            <div className="username">@{user.email}</div>
          </div>
        </div>

        <div>{userRoles.join(", ") || "No Role"}</div>
        {/* <div className="location">{user.points_balance ?? 0}</div> */}
        <div className="action">
          <Link to={`/dashboard/users/${user.id}`}>View</Link>
          {!isAdmin && (
            <Link onClick={() => handleDelete(user.id)} className="btn-delete">
              Delete
            </Link>
          )}
        </div>
      </div>
    );
  });

  return (
    <div className="users-page">
      {/* Role Filter Buttons - Left */}
      <div className="role-buttons-vertical">
        <button 
          className={roleFilter === "" ? "active" : ""} 
          onClick={() => setRoleFilter("")}
        >
          All
        </button>

        {roles.map(role => (
          <button
            key={role.id}
            className={roleFilter === role.name ? "active" : ""}
            onClick={() => setRoleFilter(role.name)}
          >
            {role.name.charAt(0).toUpperCase() + role.name.slice(1)}
          </button>
        ))}
      </div>

      {/* Users Table + Create Buttons */}
      <div className="users-table-container">
        <div className="users-table">
          <div className="list-header">
            <div>User</div>
            <div>Role</div>
            {/* <div>Points</div> */}
            <div>Action</div>
          </div>
          {renderUsers}
        </div>

        {/* Single Create User Button on Right */}
        <div className="create-user-buttons-right">
          <button
            className="btn-create-user"
            onClick={() => navigate(`/dashboard/users/create`)}
          >
            + Create User
          </button>
        </div>
      </div>
    </div>
  );
}
