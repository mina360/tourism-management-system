import { Routes, Route } from 'react-router-dom';
import LoginPage from './Pages/LoginPage';
import './App.css';
import Dashboard from './Pages/Dashboard/Dashboard';
import RequireAuth from './Pages/RequireAuth';
import PersistLogin from './Pages/PersistLogin';
import RequireAdmin from './Pages/RequireAdmin';
import Forbidden from './Pages/Forbidden';
import Users from './Pages/Dashboard/Users/Users';
import CreateTrip from './Pages/Dashboard/Trips/CreateTrip';
import Trips from './Pages/Dashboard/Trips/Trips';
import PrivateTrips from './Pages/Dashboard/Trips/PrivateTrips';
import TripDetail from './Pages/Dashboard/Trips/TripDetail';
import EditTrip from './Pages/Dashboard/Trips/EditTrip';
import Categories from './Pages/Dashboard/ContentManagement/Categories';
import Settings from './Pages/Dashboard/ContentManagement/Settings';
import Roles from './Pages/Dashboard/ContentManagement/Roles';
import TripBookings from './Pages/Dashboard/Bookings/TripBookings';
import UserProfile from './Pages/Dashboard/Users/UserProfile';
import BookingDetails from './Pages/Dashboard/Users/BookingDetails';
import BlackListRequests from './Pages/Dashboard/Blacklist/BlackListRequests';
import Activities from './Pages/Dashboard/Activities/Activities';
import ActivityDetail from './Pages/Dashboard/Activities/ActivityDetail';
import Hotels from './Pages/Dashboard/TravelServices/Hotels';
import HotelRooms from './Pages/Dashboard/TravelServices/HotelRooms';
import Attractions from './Pages/Dashboard/ContentManagement/Attractions';
import GeminiChat from './Pages/Dashboard/GeminiChat';
import PrivateTripRequest from './Pages/Dashboard/Trips/PrivateTripRequests';


function App() {
  return (
    <div>
      <Routes>
        <Route path='/login' element={<LoginPage />} />
        <Route path='/' element={<LoginPage />} />
        <Route element={<PersistLogin />}>
          <Route element={<RequireAdmin />}>
            <Route element={<RequireAuth />}>
              <Route path='/dashboard' element={<Dashboard />}>
                <Route path='users' element={<Users />} />
                <Route path='users/:id' element={<UserProfile />} />
                <Route path='bookings/:booking_id' element={<BookingDetails />} />
                <Route path='trip/create' element={<CreateTrip />} />
                <Route path='trips' element={<Trips />} />
                <Route path='trip/:trip_id/details' element={<TripDetail />} />
                <Route path='trip/:trip_id/edit' element={<EditTrip />} />
                <Route path='availability/:id/bookings' element={<TripBookings />} />
                <Route path='categories' element={<Categories />} />
                <Route path='settings' element={<Settings />} />
                <Route path='roles' element={<Roles />} />
                <Route path='blacklists-requests' element={<BlackListRequests />} />
                <Route path='activities' element={<Activities />} />
                <Route path='activity/:activity_id/details' element={<ActivityDetail />} />
                <Route path='hotels' element={<Hotels />} />
                <Route path='hotel/:hotel_id/rooms' element={<HotelRooms />} />
                <Route path='attractions' element={<Attractions />} />
                <Route path='private-trips/:id' element={<PrivateTripRequest />} />
                <Route path='private-trips-requests' element={<PrivateTrips />} />
                <Route path='chat' element={<GeminiChat />} />
              </Route>
            </Route>
          </Route>
        </Route>
        <Route path="/forbidden" element={<Forbidden />} />
      </Routes>
    </div>
  );
}

export default App;
