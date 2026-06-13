import { createContext, useState } from "react";

export const User = createContext({});

export default function UserProvider({ children }) {
    const [auth, setAuth] = useState(() => {
        const stored = localStorage.getItem("auth");
        return stored ? JSON.parse(stored) : {};
    });

    return (
        <User.Provider value={{ auth, setAuth }}>
            {children}
        </User.Provider>
    );
}
