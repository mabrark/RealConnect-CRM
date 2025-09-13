import axios from "axios";

const API = axios.create({
  baseURL: "http://localhost/RealConnect-CRM/backend", // change if needed
  headers: { "Content-Type": "application/json" }
});

export default API;
