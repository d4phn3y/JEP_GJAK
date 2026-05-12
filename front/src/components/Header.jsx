import { Link, useNavigate, useLocation } from "react-router-dom";
import { useEffect, useState } from "react";

function Header() {
  const navigate = useNavigate();
  const location = useLocation(); // ← SHTUAR: detekton ndryshimin e route-it
  const [loggedin, setLoggedin] = useState(false);
  const [roleId, setRoleId] = useState(null);

  // Tani useEffect varet nga [location] — ekzekutohet pas çdo navigate()
  useEffect(() => {
    const storedLoggedin = localStorage.getItem("loggedin");
    const storedRoleId = localStorage.getItem("role_id");

    if (storedLoggedin) {
      try {
        setLoggedin(JSON.parse(storedLoggedin));
      } catch {
        setLoggedin(true);
      }
    } else {
      setLoggedin(false); // ← RREGULLUAR: resetohet kur del nga sistemi
    }

    setRoleId(storedRoleId ? Number(storedRoleId) : null);
  }, [location]); // ← KYÇJA: ri-lexon localStorage pas çdo ndryshimi të route-it

  const handleLogout = () => {
    localStorage.removeItem("loggedin");
    localStorage.removeItem("user_id");
    localStorage.removeItem("role_id");

    setLoggedin(false);
    setRoleId(null);

    navigate("/login");
  };

  return (
    <nav className="bg-white border-b border-red-400 shadow-sm">
      <div className="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
        <div className="flex items-center gap-3">
          <div className="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white font-bold">
            BD
          </div>
          <span className="text-xl font-semibold text-gray-800">
            Blood Donation
          </span>
        </div>

        <div className="hidden md:flex items-center gap-8">
          {!loggedin && (
            <>
              <Link
                to="/"
                className="text-gray-700 hover:text-red-600 transition font-medium"
              >
                Home
              </Link>
              <Link
                to="/login"
                className="text-gray-700 hover:text-red-600 transition font-medium"
              >
                Login
              </Link>
              <Link
                to="/register"
                className="text-gray-700 hover:text-red-600 transition font-medium"
              >
                Register
              </Link>
            </>
          )}

          {loggedin && roleId === 1 && (
            <>
              <Link to="/dashboard" className="text-gray-700 hover:text-red-600 transition font-medium">
                Dashboard
              </Link>
              <Link to="/donation" className="text-gray-700 hover:text-red-600 transition font-medium">
                Donations
              </Link>
              <Link to="/requests" className="text-gray-700 hover:text-red-600 transition font-medium">
                Requests
              </Link>
              <Link to="/categories" className="text-gray-700 hover:text-red-600 transition font-medium">
                Categories
              </Link>
            </>
          )}

          {loggedin && roleId === 2 && (
            <>
              <Link to="/dashboard" className="text-gray-700 hover:text-red-600 transition font-medium">
                Dashboard
              </Link>
              <Link to="/donation" className="text-gray-700 hover:text-red-600 transition font-medium">
                My Donations
              </Link>
              <Link to="/requests" className="text-gray-700 hover:text-red-600 transition font-medium">
                Requests
              </Link>
            </>
          )}

          {loggedin && roleId === 3 && (
            <>
              <Link to="/dashboard" className="text-gray-700 hover:text-red-600 transition font-medium">
                Dashboard
              </Link>
              <Link to="/requests" className="text-gray-700 hover:text-red-600 transition font-medium">
                Requests
              </Link>
              <Link to="/donation" className="text-gray-700 hover:text-red-600 transition font-medium">
                Donations
              </Link>
            </>
          )}
        </div>

        <div className="flex items-center gap-6">
          {loggedin && (
            <button
              onClick={handleLogout}
              className="text-gray-700 hover:text-red-600 font-medium"
            >
              Logout
            </button>
          )}

          {loggedin && (
            <div className="w-10 h-10 overflow-hidden border-2 border-red-500 rounded-full">
              <img
                src="https://cdn-icons-png.flaticon.com/512/9131/9131529.png"
                className="object-cover w-full h-full"
                alt="avatar"
              />
            </div>
          )}
        </div>
      </div>
    </nav>
  );
}

export default Header;
