import React, { useEffect, useState, useRef, useContext } from "react";
import { saveAs } from "file-saver";
import * as XLSX from "xlsx";
import axios from "axios";
import { User } from "../../../Context/UserContext";

export default function Reports() {
    const { auth } = useContext(User);
    const token = auth.token;

    const [usersPerMonth, setUsersPerMonth] = useState([]);
    const [favoritedTrips, setFavoritedTrips] = useState([]);
    const [pointsPerMonth, setPointsPerMonth] = useState([]);

    const tableRef = useRef();

    useEffect(() => {
        axios.get("http://localhost:8000/api/report-data", {
            headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
        })
        .then(res => {
            setUsersPerMonth(res.data.usersPerMonth || []);
            setFavoritedTrips(res.data.topTrips || []);
            setPointsPerMonth(res.data.pointsPerMonth || []);
        })
        .catch(err => console.error("Failed to fetch report data:", err));
    }, [token]);

    // Print the table
    const handlePrint = () => {
        const printContent = tableRef.current.innerHTML;
        const originalContents = document.body.innerHTML;
        document.body.innerHTML = printContent;
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload(); // restore React
    };

    // Export to Excel
    const handleExportExcel = () => {
        const wb = XLSX.utils.book_new();

        const ws1 = XLSX.utils.json_to_sheet(usersPerMonth);
        XLSX.utils.book_append_sheet(wb, ws1, "Users per Month");

        const ws2 = XLSX.utils.json_to_sheet(favoritedTrips);
        XLSX.utils.book_append_sheet(wb, ws2, "Most Favorited Trips");

        const ws3 = XLSX.utils.json_to_sheet(pointsPerMonth);
        XLSX.utils.book_append_sheet(wb, ws3, "Points per Month");

        XLSX.writeFile(wb, "reports.xlsx");
    };

    return (
        <div style={{ textAlign: "center", marginTop: "30px" }}>
            <h2>Reports</h2>
            <div ref={tableRef}>
                <h3>Users per Month</h3>
                <table border="1" cellPadding="5" style={{ margin: "auto", borderCollapse: "collapse" }}>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Number of Users</th>
                        </tr>
                    </thead>
                    <tbody>
                        {usersPerMonth.map((row, idx) => (
                            <tr key={idx}>
                                <td>{row.month}</td>
                                <td>{row.count}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>

                <h3>Most Favorited Trips</h3>
                <table border="1" cellPadding="5" style={{ margin: "auto", borderCollapse: "collapse", marginTop: "20px" }}>
                    <thead>
                        <tr>
                            <th>Trip Name</th>
                            <th>Favorites Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        {favoritedTrips.map((row, idx) => (
                            <tr key={idx}>
                                <td>{row.trip_name}</td>
                                <td>{row.favorites_count}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>

                <h3>Points Awarded per Month</h3>
                <table border="1" cellPadding="5" style={{ margin: "auto", borderCollapse: "collapse", marginTop: "20px" }}>
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        {pointsPerMonth.map((row, idx) => (
                            <tr key={idx}>
                                <td>{row.month}</td>
                                <td>{row.points_awarded}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            <div style={{ marginTop: "20px" }}>
                <button onClick={handlePrint} style={{ marginRight: "10px" }}>Print</button>
                <button onClick={handleExportExcel}>Export to Excel</button>
            </div>
        </div>
    );
}
