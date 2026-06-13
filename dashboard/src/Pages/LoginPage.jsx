import { useContext, useState } from 'react';
import axios from 'axios';
import { User } from '../Context/UserContext';
import { useNavigate } from 'react-router-dom';
import Cookies from 'universal-cookie';
import img from '../Assets/1a8e3928-f696-40ee-b996-432edfe9cd8e.jpg';
import "./login.css";

export default function LoginPage() {
  
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [accept, setAccept] = useState(false);
  const [Err, setErr] = useState(false);
  const nav = useNavigate();
  const cookie = new Cookies();
  
  // Get User Context
  const user = useContext(User);
      
  async function Submit(e) {
    e.preventDefault()
    setAccept(true)
    try {
        let res = await axios.post("http://127.0.0.1:8000/api/login", {
            email: email,
            password: password,
        })
        const token = res.data.access_token
        cookie.set("Bearer", token)
  
        const userDetails = res.data.user
        user.setAuth({ token, userDetails });
        localStorage.setItem("auth", JSON.stringify({ token, userDetails }));
  
        if (userDetails.roles.includes('admin')) {
            nav("/dashboard");
        } else {
            nav("/forbidden");
        }
  
      } catch (err) {
        if(err.response.status === 401) {
            setErr(true)
        }
        setAccept(true)
      }
  }

  return (
    <div>
      <div className="login-parent">
        <form className="login-form-div" onSubmit={Submit}>
          <h1 className="login-h1">Login</h1>
          <label htmlFor="email" className="login-label-name">Email:</label>
          <input 
              id="email" 
              type="email" 
              placeholder="Email..." 
              required
              value={email}  
              onChange={(e) => setEmail(e.target.value)}
          />
          <label htmlFor="password" className="login-label-name">Password:</label>
          <input 
              id="password" 
              type="password" 
              placeholder="Password..." 
              required
              value={password}  
              onChange={(e) => setPassword(e.target.value)}
          />
          {password.length < 8 && accept && (
              <p className="error">Password must be at least 8 characters!</p>
          )}

          {Err && accept && (
              <p className="error">Wrong email or password!</p>
          )}
          <div>
              <button type="submit" className="login-button">Login</button>
          </div>
        </form>
        <img src={img} className="login-img-div" alt="img" />
      </div>
    </div>
  );
}