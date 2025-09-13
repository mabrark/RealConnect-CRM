import { useAuth } from "../context/AuthContext";

export default function Dashboard() {
  const { user } = useAuth();

  return (
    <div className="page">
      <h2>Welcome, {user?.name}</h2>
      <p>Role: {user?.role}</p>
      <p>This is your CRM dashboard.</p>
    </div>
  );
}
