import { useContext } from "react";
import { Navigate, Outlet } from "react-router-dom";
import { User } from "../Context/UserContext";

export default function RequireAdmin() {
    const { auth } = useContext(User);

    if (!auth.token) {
        return <Navigate to="/login" replace />;
    }

    if (!auth.userDetails?.roles?.includes("admin")) {
        return <Navigate to="/forbidden" replace />;
    }

    return <Outlet />;
}
