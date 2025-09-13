import { Routes, Route } from "react-router-dom";
import Navbar from "./components/Navbar";
import PrivateRoute from "./components/PrivateRoute";
import Login from "./pages/Login";
import Register from "./pages/Register";
import Dashboard from "./pages/Dashboard";
import Listings from "./pages/Listings";
import Analytics from "./pages/Analytics";

export default function App() {
  return (
    <>
      <Navbar />
      <Routes>
        <Route path="/" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route
          path="/dashboard"
          element={<PrivateRoute><Dashboard /></PrivateRoute>}
        />
        <Route
          path="/listings"
          element={<PrivateRoute><Listings /></PrivateRoute>}
        />
        <Route
          path="/analytics"
          element={<PrivateRoute><Analytics /></PrivateRoute>}
        />
      </Routes>
    </>
  );
}
