import React from 'react';
import ReactDOM from 'react-dom/client';
import './demoApi';
import App from './App';
import { BrowserRouter as Router } from 'react-router-dom';
import UserProvider from './Context/UserContext';

const root = ReactDOM.createRoot(document.getElementById('root'));
root.render(
    <Router basename="/tourism-management-system">
      <UserProvider>
          <App />
      </UserProvider>
    </Router>
);
