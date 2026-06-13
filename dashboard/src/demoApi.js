import axios from "axios";

const isDemo =
  window.location.hostname.includes("github.io") ||
  process.env.REACT_APP_DEMO === "true";

const demoUser = {
  id: 1,
  name: "Demo Admin",
  email: "admin@demo.com",
  roles: ["admin"],
};

const addresses = [
  {
    id: 1,
    address: "Damascus Old City",
    location: { city: "Damascus", country: "Syria" },
  },
  {
    id: 2,
    address: "Aleppo Citadel Area",
    location: { city: "Aleppo", country: "Syria" },
  },
];

const categories = [
  { id: 1, category_name: "Historical", trips_count: 4, image_path: "" },
  { id: 2, category_name: "Adventure", trips_count: 2, image_path: "" },
  { id: 3, category_name: "Cultural", trips_count: 3, image_path: "" },
];

const trips = [
  {
    id: 1,
    title: "Damascus Heritage Tour",
    description: "Explore historical landmarks, traditional markets, and cultural attractions.",
    adult_price: 120,
    child_price: 60,
    final_adult_price: 99,
    final_child_price: 50,
    duration: 8,
    status: "active",
    image_path: "",
    category: categories[0],
    type: { type: "Group Trip" },
    hotel: { name: "Demo Hotel" },
    guider: { name: "Omar Guide" },
    start_address: addresses[0],
    end_address: addresses[1],
    availabilities: [
      {
        id: 1,
        start_date: "2026-07-01T09:00:00",
        end_date: "2026-07-01T17:00:00",
        capacity: 20,
        status: "available",
      },
    ],
    activities: [
      {
        id: 1,
        name: "Walking Tour",
        description: "Guided walk through historical areas.",
        adult_price: 20,
        child_price: 10,
        image_path: "",
        pivot: { activity_type: "main" },
      },
    ],
  },
  {
    id: 2,
    title: "Aleppo Citadel Experience",
    description: "A cultural tour around Aleppo's most iconic historical places.",
    adult_price: 150,
    child_price: 70,
    duration: 10,
    status: "active",
    image_path: "",
  },
];

const activities = [
  {
    id: 1,
    name: "Walking Tour",
    description: "Guided walk through old city streets.",
    adult_price: 20,
    child_price: 10,
    duration: 2,
    image_path: "",
    address: addresses[0],
    attraction: { attraction_name: "Old City" },
  },
  {
    id: 2,
    name: "Museum Visit",
    description: "Visit local museums and cultural centers.",
    adult_price: 15,
    child_price: 8,
    duration: 1,
    image_path: "",
    address: addresses[1],
    attraction: { attraction_name: "Citadel" },
  },
];

const attractions = [
  {
    id: 1,
    attraction_name: "Damascus Old City",
    info: "A historical area with rich cultural heritage.",
    image_path: "",
    address: addresses[0],
  },
  {
    id: 2,
    attraction_name: "Aleppo Citadel",
    info: "One of the most famous historical landmarks in Syria.",
    image_path: "",
    address: addresses[1],
  },
];

const hotels = [
  {
    id: 1,
    name: "Demo Palace Hotel",
    website: "https://example.com",
    contact_num: "+963 000 000 000",
    image_path: "",
    address: addresses[0],
  },
  {
    id: 2,
    name: "Sky Trip Hotel",
    website: "https://example.com",
    contact_num: "+963 111 111 111",
    image_path: "",
    address: addresses[1],
  },
];

function getMockData(config) {
  const url = config.url || "";
  const method = (config.method || "get").toLowerCase();

  if (url.includes("/api/login") || url.includes("/api/refresh-token")) {
    return {
      access_token: "demo-token",
      user: demoUser,
    };
  }

  if (url.includes("/api/logout")) {
    return { message: "Demo logout successful" };
  }

  if (url.includes("/api/dashboard/stats")) {
    return {
      tripsPerMonth: [
        { month: "Jan", trips: 4 },
        { month: "Feb", trips: 7 },
        { month: "Mar", trips: 5 },
        { month: "Apr", trips: 9 },
      ],
      bookingsPerMonth: [
        { month: "Jan", total_bookings: 12 },
        { month: "Feb", total_bookings: 18 },
        { month: "Mar", total_bookings: 14 },
        { month: "Apr", total_bookings: 22 },
      ],
      blacklistTrend: [
        { month: "Jan", total_blacklisted: 1 },
        { month: "Feb", total_blacklisted: 2 },
        { month: "Mar", total_blacklisted: 1 },
      ],
      avgRatingsPerTrip: [
        { trip: "Damascus", avg_rating: 4.7 },
        { trip: "Aleppo", avg_rating: 4.5 },
        { trip: "Latakia", avg_rating: 4.2 },
      ],
    };
  }

  if (url.includes("/api/report-data")) {
    return {
      usersPerMonth: [
        { month: "Jan", count: 10 },
        { month: "Feb", count: 16 },
      ],
      topTrips: [
        { trip_id: 1, favorites_count: 25 },
        { trip_id: 2, favorites_count: 18 },
      ],
      pointsPerMonth: [
        { month: "Jan", points_awarded: 150 },
        { month: "Feb", points_awarded: 230 },
      ],
    };
  }

  if (url.includes("/api/view-all-users")) {
    return {
      all_users: [
        {
          id: 1,
          name: "Demo Admin",
          email: "admin@demo.com",
          image_path: "",
          roles: [{ name: "admin" }],
        },
        {
          id: 2,
          name: "Sara Tourist",
          email: "sara@example.com",
          image_path: "",
          roles: [{ name: "tourist" }],
        },
        {
          id: 3,
          name: "Omar Guide",
          email: "omar@example.com",
          image_path: "",
          roles: [{ name: "tour_guider" }],
        },
      ],
    };
  }

  if (url.includes("/api/view-user-profile/")) {
    return {
      user: {
        id: 2,
        name: "Sara Tourist",
        email: "sara@example.com",
        image_path: "",
        roles: [{ name: "tourist" }],
      },
    };
  }

  if (url.includes("/api/roles-permissions/roles")) {
    return {
      roles: [
        { id: 1, name: "admin" },
        { id: 2, name: "tourist" },
        { id: 3, name: "tour_guider" },
      ],
    };
  }

  if (url.includes("/api/roles-permissions/permissions")) {
    return {
      permissions: [
        { id: 1, name: "manage users" },
        { id: 2, name: "manage trips" },
        { id: 3, name: "manage bookings" },
      ],
    };
  }

  if (url.includes("/api/trips/all-trips")) {
    return { trips };
  }

  if (url.includes("/api/trips/trip-details/")) {
    return { trip: trips[0] };
  }

  if (url.includes("/api/categories/view-all")) {
    return { categories };
  }

  if (url.includes("/api/type/view-all")) {
    return {
      types: [
        { id: 1, type: "Group Trip" },
        { id: 2, type: "Private Trip" },
      ],
    };
  }

  if (url.includes("/api/view-all-guiders")) {
    return {
      guiders: [
        { id: 3, name: "Omar Guide" },
        { id: 4, name: "Lina Guide" },
      ],
    };
  }

  if (url.includes("/api/addresses/view-all")) {
    return { addresses };
  }

  if (url.includes("/api/activities/view-all")) {
    return { activities };
  }

  if (url.includes("/api/attractions/view-all")) {
    return { attractions };
  }

  if (url.includes("/api/hotels/all-hotels")) {
    return { hotels };
  }

  if (url.includes("/api/admin/private-trip-requests-card")) {
    return [
      {
        id: 1,
        status: "pending",
        date: "2026-07-10",
        approximate_budget: 300,
        duration: 8,
        guider: { name: "Omar Guide" },
      },
      {
        id: 2,
        status: "accepted_by_admin",
        date: "2026-08-02",
        approximate_budget: 500,
        duration: 12,
        guider: { name: "Lina Guide" },
      },
    ];
  }

  if (url.includes("/api/admin/private-trip-request-details/")) {
    return {
      id: 1,
      status: "pending",
      date: "2026-07-10",
      approximate_budget: 300,
      duration: 8,
      guider: { name: "Omar Guide" },
      activities: [],
      participants: [],
    };
  }

  if (method === "post") {
    return {
      message: "Demo action completed successfully.",
      activity: activities[0],
      attraction: attractions[0],
    };
  }

  return {};
}

if (isDemo) {
  axios.interceptors.request.use((config) => {
    const url = config.url || "";

    const isBackendRequest =
      url.includes("127.0.0.1:8000") ||
      url.includes("localhost:8000");

    if (isBackendRequest) {
      config.adapter = async () => ({
        data: getMockData(config),
        status: 200,
        statusText: "OK",
        headers: {},
        config,
        request: {},
      });
    }

    return config;
  });
}