import axios from 'axios';

export const fetchActivities = async (token) => {
  const res = await axios.get("http://localhost:8000/api/activities/view-all", {
    headers: {
      Accept: "application/json",
      Authorization: "Bearer " + token
    }
  });
  return res.data.activities;
};

export const addAvailabilityToTrip = async (trip_id, data, token) => {
  return await axios.post(
    `http://localhost:8000/api/trips/add-availability-to-trip/${trip_id}`,
    data,
    {
      headers: {
        Accept: "application/json",
        Authorization: "Bearer " + token
      }
    }
  );
};

export const addActivityToTrip = async (trip_id, activitiesArray, token) => {
  return await axios.post(
    `http://localhost:8000/api/trips/add-activities-to-trip/${trip_id}`,
    { activities: activitiesArray },
    {
      headers: {
        Accept: "application/json",
        Authorization: "Bearer " + token
      }
    }
  );
};

export const fetchCategories = async (token) => {
  const res = axios.get("http://localhost:8000/api/categories/view-all", { 
    headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
    },
  });
  return (await res).data.categories; 
};

export const fetchTypes = async (token) => {
  const res = axios.get("http://localhost:8000/api/type/view-all", { 
    headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
    },
  });
  return (await res).data.types; 
};

export const fetchGuiders = async (token) => {
  const res = axios.get("http://localhost:8000/api/view-all-guiders", { 
    headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
    },
  });
  return (await res).data.guiders; 
};

export const fetchHotels = async (token) => {
  const res = axios.get("http://localhost:8000/api/hotels/all-hotels", { 
    headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
    },
  });
  return (await res).data.hotels; 
};

export const fetchAddresses = async (token) => {
  const res = axios.get("http://localhost:8000/api/addresses/view-all", { 
    headers: {
        Accept: "Application/json",
        Authorization: "Bearer " + token,
    },
  });
  return (await res).data.addresses; 
};