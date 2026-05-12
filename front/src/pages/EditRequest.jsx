import React, { useEffect, useState } from "react";
import axios from "axios";
import { useNavigate, useParams, Link } from "react-router-dom";

function EditRequest() {
  const navigate = useNavigate();
  const { id } = useParams();

  const [categories, setCategories] = useState([]);
  const [formData, setFormData] = useState({
    category_id: "",
    hospital_name: "",
    quantity: "",
    priority: "",
  });
  const [error, setError] = useState("");

  useEffect(() => {
    fetchCategories();
    fetchRequest();
  }, [id]);

  const fetchCategories = async () => {
    try {
      const response = await axios.get(
        "http://localhost/projektiphp/api/categories/all.php"
      );
      setCategories(response.data.categories || []);
    } catch (err) {
      console.error("Error fetching categories:", err);
    }
  };

  const fetchRequest = async () => {
    try {
      const response = await axios.get(
        `http://localhost/projektiphp/api/requests/single.php?id=${id}`
      );

      const request = response.data.request;

      if (request) {
        setFormData({
          category_id: request.category_id || "",
          hospital_name: request.hospital_name || "",
          quantity: request.quantity || "",
          priority: request.priority || "",
        });
      }
    } catch (err) {
      console.error("Error fetching request:", err);
      setError("Failed to load request data");
    }
  };

  const handleChange = (e) => {
    setFormData((prev) => ({
      ...prev,
      [e.target.name]: e.target.value,
    }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError("");

    try {
      const response = await axios.put(
        "http://localhost/projektiphp/api/requests/update.php",
        {
          id,
          ...formData,
        },
        {
          headers: {
            "Content-Type": "application/json",
          },
        }
      );

      if (response.data.message === true) {
        navigate("/requests");
      } else {
        setError(response.data.error || "Failed to update request");
      }
    } catch (err) {
      console.error("Error updating request:", err);
      setError("Server error while updating request");
    }
  };

  return (
    <section className="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500 mt-20">
      <h2 className="text-2xl font-semibold text-gray-800 mb-6">
        Update Request
      </h2>

      {error && (
        <div className="mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
          {error}
        </div>
      )}

      <form onSubmit={handleSubmit}>
        <div className="mb-4">
          <label className="block text-gray-700 font-medium">Blood Type</label>
          <select
            name="category_id"
            value={formData.category_id}
            onChange={handleChange}
            className="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
            required
          >
            <option value="">Select blood type</option>
            {categories.map((cat) => (
              <option key={cat.id} value={cat.id}>
                {cat.name}
              </option>
            ))}
          </select>
        </div>

        <div className="mb-4">
          <label className="block text-gray-700 font-medium">Quantity</label>
          <input
            type="number"
            name="quantity"
            min="1"
            value={formData.quantity}
            onChange={handleChange}
            className="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
            required
          />
        </div>

        <div className="mb-4">
          <label className="block text-gray-700 font-medium">Hospital Name</label>
          <input
            type="text"
            name="hospital_name"
            value={formData.hospital_name}
            onChange={handleChange}
            className="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
            required
          />
        </div>

        <div className="mb-4">
          <label className="block text-gray-700 font-medium">Priority</label>
          <select
            name="priority"
            value={formData.priority}
            onChange={handleChange}
            className="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
            required
          >
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
            <option value="critical">Critical</option>
          </select>
        </div>

        <button
          type="submit"
          className="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition"
        >
          Update
        </button>

        <p className="text-center text-gray-600 mt-6">
          <Link to="/requests" className="text-red-600 font-medium hover:underline">
            Back
          </Link>
        </p>
      </form>
    </section>
  );
}

export default EditRequest;