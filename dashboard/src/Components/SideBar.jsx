import { NavLink } from "react-router-dom";
import logo from '../Assets/logo2.jpg';
import "./SideBar.css";

export default function SideBar() {
  return (
    <aside className="sidebar">
      <div className="sidebar-header">
        <img src={logo} alt="Sky Trip Logo" />
        <h2 className="sidebar-title">Sky Trip</h2>
      </div>

      <ul className="sidebar-links">
      {/* Main Menu */}
      <h4>
        <span className="menu-category-title">Main Menu</span>
        <div className="menu-separator"></div>
      </h4>
      <li>
        <NavLink to="/dashboard" className="nav-link" end>
          <span className="material-symbols-outlined">dashboard</span>
          Dashboard
        </NavLink>
      </li>
      <li>
        <NavLink to="/dashboard/users" className="nav-link">
          <span className="material-symbols-outlined">groups</span>
          Users
        </NavLink>
      </li>
      <li>
        <NavLink to="/dashboard/roles" className="nav-link">
          <span className="material-symbols-outlined">supervisor_account</span>
          Roles
        </NavLink>
      </li>
      {/* <li>
        <NavLink to="/dashboard/permissions" className="nav-link">
          <span className="material-symbols-outlined">lock</span>
          Permissions
        </NavLink>
      </li> */}
      <li>
        <NavLink to="/dashboard/blacklists-requests" className="nav-link">
          <span className="material-symbols-outlined">block</span>
          Blacklist
        </NavLink>
      </li>

      {/* <li>
        <NavLink to="/dashboard/blacklists-requests" className="nav-link">
          <span className="material-symbols-outlined">payment</span>
          Payments
        </NavLink>
      </li> */}

      {/* Experiences */}
      <h4>
        <span className="menu-category-title">Experiences</span>
        <div className="menu-separator"></div>
      </h4>
      <li>
        <NavLink to="/dashboard/private-trips-requests" className="nav-link">
          <span className="material-symbols-outlined">event</span>
          Private Trips
        </NavLink>
      </li>
      <li>
        <NavLink to="/dashboard/trip/create" className="nav-link">
          <span className="material-symbols-outlined">add_location_alt</span>
          Create Trip
        </NavLink>
      </li>
      <li>
        <NavLink to="/dashboard/trips" className="nav-link">
          <span className="material-symbols-outlined">map</span>
          All Trips
        </NavLink>
      </li>
      
      <li>
        <NavLink to="/dashboard/activities" className="nav-link">
          <span className="material-symbols-outlined">hiking</span>
          All Activities
        </NavLink>
      </li>

      {/* Travel Services */}
      <h4>
        <span className="menu-category-title">Travel Services</span>
        <div className="menu-separator"></div>
      </h4>
      <li>
        <NavLink to="/dashboard/hotels" className="nav-link">
          <span className="material-symbols-outlined">hotel</span>
          Hotels
        </NavLink>
      </li>
      {/* <li>
        <NavLink to="/dashboard/flight-classes" className="nav-link">
          <span className="material-symbols-outlined">flight_class</span>
          Flight Classes
        </NavLink>
      </li> */}

      {/* Content */}
      <h4>
        <span className="menu-category-title">Content</span>
        <div className="menu-separator"></div>
      </h4>
      <li>
        <NavLink to="/dashboard/categories" className="nav-link">
          <span className="material-symbols-outlined">category</span>
          Categories
        </NavLink>
      </li>
      {/* <li>
        <NavLink to="/dashboard/types" className="nav-link">
          <span className="material-symbols-outlined">style</span>
          Types
        </NavLink>
      </li> */}
      <li>
        <NavLink to="/dashboard/attractions" className="nav-link">
          <span className="material-symbols-outlined">attractions</span>
          Attractions
        </NavLink>
      </li>
      {/* <li>
        <NavLink to="/dashboard/locations" className="nav-link">
          <span className="material-symbols-outlined">location_on</span>
          Locations
        </NavLink>
      </li> */}

      {/* Account */}
      <h4>
        <span className="menu-category-title">Account</span>
        <div className="menu-separator"></div>
      </h4>
      {/* <li>
        <NavLink to="/dashboard/profile" className="nav-link">
          <span className="material-symbols-outlined">account_circle</span>
          Profile
        </NavLink>
      </li> */}
      <li>
        <NavLink to="/dashboard/settings" className="nav-link">
          <span className="material-symbols-outlined">settings</span>
          Settings
        </NavLink>
      </li>
      <li>
        <NavLink to="/dashboard/chat" className="nav-link">
          <span className="material-symbols-outlined">chat</span>
          Gemini
        </NavLink>
      </li>
    </ul>
    </aside>
  );
}