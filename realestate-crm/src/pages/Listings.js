import { useEffect, useState } from "react";
import API from "../services/api";

export default function Listings() {
  const [listings, setListings] = useState([]);

  useEffect(() => {
    API.get("/listings/fetch.php").then((res) => setListings(res.data));
  }, []);

  return (
    <div className="page">
      <h2>Property Listings</h2>
      <ul>
        {listings.map((l) => (
          <li key={l.id}>
            <strong>{l.title}</strong> - ${l.price} ({l.type}) in {l.location}
          </li>
        ))}
      </ul>
    </div>
  );
}
