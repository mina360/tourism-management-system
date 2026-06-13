import { Link } from 'react-router-dom';

export default function Forbidden() {
    return (
        <div style={{ textAlign: "center", padding: "2rem" }}>
            <h1>403 - Forbidden</h1>
            <p>You do not have permission to access this page.</p>
            <Link to="/login">Go to Login</Link>
        </div>
    );
}
