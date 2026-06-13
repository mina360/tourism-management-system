# Tourism Management System

A full-stack tourism management system built with a Laravel backend API and a React admin dashboard.

## Project Overview

Tourism Management System is a full-stack web application designed to manage tourism-related operations such as trips, hotels, attractions, bookings, users, tour guides, ratings, offers, and private trip requests.

The project consists of two main parts:

* **Backend:** Laravel REST API.
* **Frontend:** React admin dashboard.

A frontend-only live demo is available using mocked API responses to demonstrate the dashboard UI and navigation without requiring the backend to be deployed.

## Live Demo

Frontend demo:

```txt
https://mina360.github.io/tourism-management-system/
```

Demo login credentials:

```txt
Email: admin@demo.com
Password: 12345678
```

> Note: The live demo runs in frontend-only demo mode using mocked API responses.
> The Laravel backend source code is included in this repository but is not deployed with GitHub Pages.

## Features

### Admin Dashboard

* Dashboard statistics and charts.
* User management.
* Role and permission management.
* Trip management.
* Hotel management.
* Attraction management.
* Category and type management.
* Activity management.
* Booking management.
* Ratings management.
* Offers management.
* Private trip request management.
* Demo mode for frontend navigation and UI preview.

### Backend API

* Authentication and email verification.
* Password reset flow.
* Role-based access control.
* Admin, tourist, and tour guide roles.
* Trip and activity management.
* Booking system.
* Favorite trips.
* Ratings.
* Offers.
* Private trip requests.
* Payment-related booking fields.
* Settings management.

## Tech Stack

### Backend

* Laravel
* PHP
* MySQL
* Laravel Sanctum
* Spatie Laravel Permission
* REST API

### Frontend

* React.js
* React Router
* Axios
* Bootstrap
* Recharts
* Leaflet
* GitHub Pages

## Project Structure

```txt
tourism-management-system/
  backend/
    app/
    config/
    database/
    routes/
    resources/
    public/
    composer.json
    .env.example

  dashboard/
    public/
    src/
    package.json

  README.md
  .gitignore
```

## How to Run Locally

### 1. Clone the Repository

```bash
git clone https://github.com/mina360/tourism-management-system.git
cd tourism-management-system
```

## Backend Setup

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database settings inside `.env`:

```env
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Run migrations and seeders:

```bash
php artisan migrate --seed
```

Start the Laravel server:

```bash
php artisan serve
```

The backend will usually run at:

```txt
http://127.0.0.1:8000
```

## Frontend Setup

Open another terminal:

```bash
cd dashboard
npm install
npm start
```

The dashboard will usually run at:

```txt
http://localhost:3000
```

## Demo Mode

The React dashboard includes a demo mode for GitHub Pages.

When the app is opened from:

```txt
https://mina360.github.io/tourism-management-system/
```

the frontend uses mocked API responses instead of calling the local Laravel backend. This allows visitors to explore the dashboard UI without requiring a deployed backend server.

## Deployment

### Frontend

The React dashboard is deployed using GitHub Pages from the `gh-pages` branch.

Deployment command:

```bash
cd dashboard
npm run deploy
```

### Backend

The Laravel backend is not deployed in this repository. It can be deployed separately using platforms such as:

* VPS hosting
* Render
* Railway
* Laravel Forge
* Shared hosting that supports Laravel

## Notes

* GitHub Pages only hosts the React frontend static files.
* The Laravel backend must be hosted separately to enable real database operations.
* The live demo is intended for UI preview and portfolio demonstration.
* This project was developed as an academic/full-stack training project.
