import axios from "axios";
import { useContext, useEffect, useState } from "react";
import { Outlet } from "react-router-dom";
import { User } from "../Context/UserContext";
import LoadingScreen from "../Components/Loading";
import Cookies from "universal-cookie";

export default function PersistLogin() {
    const context = useContext(User);
    const token = context.auth.token;
    const [loading, setLoading] = useState(true);
    const cookie = new Cookies();
    const getToken = cookie.get("Bearer");

    // console.log("PersistLogin - Stored Token:", getToken);
    // console.log("PersistLogin - User Context Before Update:", context.auth);

    useEffect(() => {
        async function refresh() {
            try {
                const res = await axios.post("http://127.0.0.1:8000/api/refresh-token", null, {
                    headers: {
                        Authorization: "Bearer " + getToken,
                    },
                });

                // console.log("Token Refreshed:", res.data);

                cookie.set("Bearer", res.data.access_token);
                context.setAuth({
                    token: res.data.access_token,
                    userDetails: res.data.user,
                });
                localStorage.setItem("auth", JSON.stringify({
                    token: res.data.access_token,
                    userDetails: res.data.user
                }));

            } catch (err) {
                console.error("Token refresh failed:", err);
                cookie.remove("Bearer");
            } finally {
                setLoading(false);
            }
        }

        if (!getToken) {
            setLoading(false);
        } else {
            refresh();
        }

    }, []);

    return loading ? <LoadingScreen /> : <Outlet />;
}
