import axios from "axios";
import React, { useEffect, useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import useLocalStorage from "../hooks/useLocalStorage";

function Item() {
  const { id } = useParams();
  const navigate = useNavigate();

  const [request, setRequest] = useState(null);
  const [quantity, setQuantity] = useState(1);
  // ← RREGULLUAR: default [] jo null, që [..donation] mos të crash-ojë
  const [donation, setDonation] = useLocalStorage("donation", []);
  const [userId] = useLocalStorage("user_id", null);

  useEffect(() => {
    axios
      .get(`http://localhost/projektiphp/api/requests/single.php?id=${id}`)
      .then((res) => setRequest(res.data.requests));
  }, [id]);

  const handleAddDonation = async (e) => {
    e.preventDefault();

    // ← RREGULLUAR: sigurohemi që donation është array
    const stored = Array.isArray(donation) ? [...donation] : [];
    // ← RREGULLUAR: krahasim me == (id string vs number) ose konvertojmë
    const exists = stored.find((d) => String(d.id) === String(id));

    const newDonation = {
      id: id,
      hospital_name: request.hospital_name,
      quantity: quantity,
    };

    if (exists) {
      exists.quantity += quantity;
      setDonation(stored);
    } else {
      setDonation([...stored, newDonation]);
    }

    try {
      await axios.post(
        "http://localhost/projektiphp/api/donations/create.php",
        {
          user_id: userId,
          request_id: id,
          quantity: quantity,
        },
        { headers: { "Content-Type": "application/json" } }
      );

      alert(`${request.hospital_name} is waiting for your donation ❤️`);
      navigate("/donation");
    } catch (err) {
      console.error("Donation error:", err);
      alert("Ndodhi një gabim gjatë donacionit.");
    }
  };

  const handleTopDonor = () => {
    axios
      .post("http://localhost/projektiphp/api/donations/top.php", {
        request_id: id,
      })
      .then((response) => console.log(response.data))
      .catch((err) => console.error(err));
  };

  if (!request) return null;

  return (
    <div className="my-16 container mx-auto">
      <div className="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-10 border-t-4 border-red-600">
        <h1 className="text-3xl font-bold text-red-600 mb-2">
          {request.hospital_name}
        </h1>

        <p className="text-gray-600 text-lg mb-6">
          Needs{" "}
          <span className="font-semibold text-red-600">
            {request.quantity} Units
          </span>
        </p>

        <form onSubmit={handleAddDonation} className="flex flex-col gap-4">
          <label className="font-medium text-gray-700">
            How many units would you like to donate?
          </label>

          <input
            type="number"
            min={1}
            max={request.quantity}
            value={quantity}
            onChange={(e) => setQuantity(parseInt(e.target.value) || 1)}
            className="px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-400"
          />

          <button
            type="submit"
            className="w-full py-3 bg-red-600 text-white text-lg font-semibold rounded-md hover:bg-red-700 transition shadow-md"
          >
            Donate Now ❤️
          </button>

          <button
            type="button"
            onClick={handleTopDonor}
            className="w-full py-3 bg-red-600 text-white text-lg font-semibold rounded-md hover:bg-red-700 transition shadow-md"
          >
            Top Donor
          </button>
        </form>
      </div>
    </div>
  );
}

export default Item;
