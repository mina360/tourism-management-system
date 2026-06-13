import { useEffect, useState, useContext } from "react";
import axios from "axios";
import { useLocation, Outlet } from "react-router-dom";
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, LineChart, Line } from "recharts";
import * as XLSX from "xlsx";
import { saveAs } from "file-saver";
import SideBar from "../../Components/SideBar";
import TopBar from '../../Components/TopBar';
import './dashboard.css';
import { User } from "../../Context/UserContext";

export default function Dashboard() {
    const [stats, setStats] = useState({
        tripsPerMonth: [],
        bookingsPerMonth: [],
        blacklistTrend: [],
        avgRatingsPerTrip: []
    });
    const [loading, setLoading] = useState(true);

    const location = useLocation();
    const isMainDashboard = location.pathname === "/dashboard";

    const context = useContext(User);
    const token = context?.auth?.token;

    useEffect(() => {
        if (!isMainDashboard) return;

        axios.get("http://127.0.0.1:8000/api/dashboard/stats", {
            headers: {
                Accept: "application/json",
                Authorization: "Bearer " + token
            }
        })
        .then(res => {
            setStats(res.data);
            setLoading(false);
        })
        .catch(err => {
            console.error(err);
            setLoading(false);
        });
    }, [isMainDashboard, token]);

    
const handleDownloadReports = async () => {
  try {
    const res = await axios.get("http://127.0.0.1:8000/api/report-data", {
      headers: { Authorization: `Bearer ${token}`, Accept: "application/json" }
    });

    const { usersPerMonth = [], topTrips = [], pointsPerMonth = [] } = res.data || {};

    // --- Users Per Month ---
    if (usersPerMonth.length > 0) {
      const wbUsers = XLSX.utils.book_new();
      const usersSheet = XLSX.utils.json_to_sheet(
        usersPerMonth.map(u => ({ Month: u.month, Users: u.count }))
      );
      XLSX.utils.book_append_sheet(wbUsers, usersSheet, "Users Per Month");
      XLSX.writeFile(wbUsers, "users_per_month.xlsx");
    }

    // --- Top Trips ---
    if (topTrips.length > 0) {
      const wbTrips = XLSX.utils.book_new();
      const tripsSheet = XLSX.utils.json_to_sheet(
        topTrips.map(t => ({ TripID: t.trip_id, Favorites: t.favorites_count }))
      );
      XLSX.utils.book_append_sheet(wbTrips, tripsSheet, "Top Trips");
      XLSX.writeFile(wbTrips, "top_trips.xlsx");
    }

    // --- Points Per Month ---
    if (pointsPerMonth.length > 0) {
      const wbPoints = XLSX.utils.book_new();
      const pointsSheet = XLSX.utils.json_to_sheet(
        pointsPerMonth.map(p => ({ Month: p.month, Points: Number(p.points_awarded) }))
      );
      XLSX.utils.book_append_sheet(wbPoints, pointsSheet, "Points Per Month");
      XLSX.writeFile(wbPoints, "points_per_month.xlsx");
    }

    alert("Reports downloaded successfully!");

  } catch (err) {
    console.error("Failed to download reports:", err);
    alert("Failed to download reports. Check console for details.");
  }
};



    return (
        <div className="dashboard-layout">
            <SideBar />
            <div className="main-area">
                <TopBar />
                

                <div className="dashboard-content">
                    {isMainDashboard && !loading && (
                        <div className="charts-grid">
                            {/* Trips Booked per Month */}
                            <div className="chart-box">
                                <h2>Trips Booked per Month</h2>
                                <BarChart width={400} height={250} data={stats.tripsPerMonth} margin={{ top: 20, right: 20, left: 20, bottom: 5 }}>
                                    <CartesianGrid strokeDasharray="3 3" />
                                    <XAxis dataKey="month" />
                                    <YAxis />
                                    <Tooltip />
                                    <Legend />
                                    <Bar dataKey="trips" fill="#82ca9d" />
                                </BarChart>
                            </div>

                            {/* Bookings per Month */}
                            <div className="chart-box">
                                <h2>Bookings per Month</h2>
                                <BarChart width={400} height={250} data={stats.bookingsPerMonth} margin={{ top: 20, right: 20, left: 20, bottom: 5 }}>
                                    <CartesianGrid strokeDasharray="3 3" />
                                    <XAxis dataKey="month" />
                                    <YAxis />
                                    <Tooltip />
                                    <Legend />
                                    <Bar dataKey="total_bookings" fill="#8884d8" />
                                </BarChart>
                            </div>

                            {/* Blacklist Trend */}
                            <div className="chart-box">
                                <h2>Blacklisted Users Trend</h2>
                                <LineChart width={400} height={250} data={stats.blacklistTrend} margin={{ top: 20, right: 20, left: 20, bottom: 5 }}>
                                    <CartesianGrid strokeDasharray="3 3" />
                                    <XAxis dataKey="month" />
                                    <YAxis />
                                    <Tooltip />
                                    <Legend />
                                    <Line type="monotone" dataKey="total_blacklisted" stroke="#ff7300" />
                                </LineChart>
                            </div>

                            {/* Average Ratings per Trip */}
                            <div className="chart-box">
                                <h2>Average Ratings per Trip</h2>
                                <BarChart width={400} height={250} data={stats.avgRatingsPerTrip} margin={{ top: 20, right: 20, left: 20, bottom: 5 }}>
                                    <CartesianGrid strokeDasharray="3 3" />
                                    <XAxis dataKey="trip" />
                                    <YAxis />
                                    <Tooltip />
                                    <Legend />
                                    <Bar dataKey="avg_rating" fill="#ffc658" />
                                </BarChart>
                            </div>
                        </div>
                    )}
                    <div style={{ display: 'flex', justifyContent: 'center', margin: '20px 0' }}>
        <button onClick={handleDownloadReports}>Download Reports</button>
    </div>
                    <Outlet />
                </div>
            </div>
        </div>
    );
}
