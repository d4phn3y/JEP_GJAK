import axios from "axios";
import React from "react";
import { useNavigate } from "react-router-dom";

function Register() {
  const navigate = useNavigate();

  const handleRegister = async (event) => {
    event.preventDefault();

    const form = event.target.elements;

    const user = {
      fullname: form.fullname.value,
      email: form.email.value,
      password: form.password.value,
    };

    if (form.password.value !== form.repeat_password.value) {
      alert("Passwords not matching!");
      return;
    }

    try {
      const response = await axios.post(
        "http://localhost/projektiphp/api/auth/register.php",
        user,
        {
          headers: {
            "Content-Type": "application/json",
          },
        }
      );

      if (response.data.message) {
        alert(response.data.message);
        navigate("/login");
      }else if (response.data.error) {
        alert(response.data.error);
      } else {
        alert("Unexpected response from server");
      }
    } catch (error) {
      alert("Registration failed");
      console.log(error);
    }
  };

  return (
    <div className="w-[500px] mx-auto my-16">
      <h2 className="text-3xl font-bold text-red-600 text-center mb-2">
        Blood Donation
      </h2>

      <p className="text-center text-gray-600 mb-8">
        Create your account to continue
      </p>

      <div className="bg-white p-8 shadow-lg rounded-xl border-t-4 border-red-500">
        <h2 className="text-xl font-semibold text-gray-800 mb-6">Register</h2>

        <form onSubmit={handleRegister}>
          <div className="grid grid-cols-1 gap-6">
            <div>
              <label className="text-gray-700">Fullname</label>
              <input name="fullname" type="text" className="block w-full px-4 py-2 mt-2 border rounded-md focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"/>
            </div>

            <div>
              <label className="text-gray-700">Email Address</label>
              <input name="email" type="email" className="block w-full px-4 py-2 mt-2 border rounded-md focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"/>
            </div>

            <div>
              <label className="text-gray-700">Password</label>
              <input name="password" type="password" className="block w-full px-4 py-2 mt-2 border rounded-md focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"/>
            </div>

            <div>
              <label className="text-gray-700">Password Confirmation</label>
              <input name="repeat_password" type="password" className="block w-full px-4 py-2 mt-2 border rounded-md focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"/>
            </div>
          </div>

          <div className="flex justify-end mt-6">
            <button className="px-8 py-2.5 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
              Register
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

export default Register;
