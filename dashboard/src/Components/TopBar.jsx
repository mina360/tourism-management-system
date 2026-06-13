import axios from "axios";
import { useLocation, useNavigate, matchPath } from "react-router-dom";
import Cookies from "universal-cookie";
import { User } from '../Context/UserContext';
import { useContext } from "react";
import './logoutButton.css';
import './TopBar.css';


export default function TopBar() {

    const location = useLocation();

    const navigate = useNavigate();
    const cookie = new Cookies()
    const token = cookie.get('Bearer')

    const user = useContext(User);

    async function handleLogout() {
        try {
            await axios.post('http://127.0.0.1:8000/api/logout', null, {
                headers: {
                    Authorization: "Bearer " + token
                }
            });
        } catch (err) {
            console.error("Logout failed:", err);
        }
        cookie.remove('Bearer');
        localStorage.removeItem("auth"); 
        navigate("/login");
    }


    const getPageDisplayName = (pathname) => {
        if (matchPath("/dashboard/trip/:id/edit", pathname)) {
            return 'Edit Trip';
        }

        if (pathname === '/dashboard/trip/create') {
            return 'Create Trip';
        }

        switch (pathname) {
            case '/dashboard':
                return 'Dashboard Overview';
            case '/dashboard/users':
                return 'Users';
            case '/dashboard/trips':
                return 'All Trips';
            case '/dashboard/profile':
                return 'Profile';
            case '/dashboard/settings':
                return 'Settings';
            case '/dashboard/categories':
                return 'Categories';
            case '/dashboard/bookings':
                return 'Trip Bookings';
            case '/dashboard/roles':
                return 'Roles & Permissions';
            case '/dashboard/blacklists-requests':
                return 'Blacklist';
            case '/dashboard/private-trips-requests':
                return 'Private Trips';
            case '/dashboard/activities':
                return 'All Activities';
            case '/dashboard/hotels':
                return 'Hotels';
            case '/dashboard/attractions':
                return 'Attactions';
            case '/dashboard/chat':
                return 'Gemini AI';
            default:
                return 'Trip Details';
        }
    };

    const currentPageName = getPageDisplayName(location.pathname);

    return (
        <div className="topbar">
        <div className="topbar-left">
            <h2 className="topbar-page-title">{currentPageName}</h2>
        </div>

        <div className="topbar-right">
            <div className="user-info">
            <span className="material-symbols-outlined user-icon">account_circle</span>
            <span className="user-text">admin</span>
            </div>
            <button className="logout-button" onClick={handleLogout}>Logout</button>
        </div>
    </div>
    );
} 