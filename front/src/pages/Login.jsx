import useLocalStorage from "../hooks/useLocalStorage";
import axios from "axios";
import React from "react";
import { useNavigate } from "react-router-dom";

function Login() {
  const navigate = useNavigate();

  const [loggedin, setLoggedin] = useLocalStorage("loggedin", null);
  const [userId, setUserId] = useLocalStorage("user_id", null);
  const [roleId, setRoleId] = useLocalStorage("role_id", null);

  const handleLogin = async (event) => {
    event.preventDefault();

    const form = event.target.elements;

    const user = {
      email: form.email.value,
      password: form.password.value,
    };

    try {
      const response = await axios.post(
        "http://localhost/projektiphp/api/auth/login.php",
        user,
        {
          headers: {
            "Content-Type": "application/json",
          },
        }
      );

      console.log("LOGIN RESPONSE:", response.data);

      if (response.data.message === true) {
        console.log("LOGIN RESPONSE:", response.data);
console.log("ROLE_ID FROM BACKEND:", response.data.role_id);
console.log("ROLE AS NUMBER:", Number(response.data.role_id));
        const role = Number(response.data.role_id);

        setLoggedin(true);
        setUserId(response.data.user_id);
        setRoleId(role);

        console.log("ROLE AFTER LOGIN:", role, typeof role);

        if (role === 1) {
          navigate("/dashboard");
        } else if (role === 2) {
          navigate("/donation");
        } else if (role === 3) {
          navigate("/requests");
        } else {
          navigate("/dashboard");
        }
      } else {
        alert(response.data.message || "Login failed");
      }
    } catch (error) {
      console.log("LOGIN ERROR:", error);
      alert("Server error, try again");
    }
  };

  return (
    <div className="w-[450px] mx-auto my-16">
      <h2 className="text-3xl font-bold text-red-600 text-center mb-2">
        Blood Transfusion System
      </h2>

      <p className="text-center text-gray-600 mb-8">Login to continue</p>

      <div className="bg-white p-8 shadow-lg rounded-xl border-t-4 border-red-500">
        <h2 className="text-xl font-semibold text-gray-800 mb-6">Login</h2>

        <form onSubmit={handleLogin}>
          <div className="grid grid-cols-1 gap-6">
            <div>
              <label className="text-gray-700">Email Address</label>
              <input
                name="email"
                type="email"
                required
                className="block w-full px-4 py-2 mt-2 border rounded-md focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
              />
            </div>

            <div>
              <label className="text-gray-700">Password</label>
              <input
                name="password"
                type="password"
                required
                className="block w-full px-4 py-2 mt-2 border rounded-md focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
              />
            </div>
          </div>

          <div className="flex justify-end mt-6">
            <button className="px-8 py-2.5 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
              Login
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

export default Login;