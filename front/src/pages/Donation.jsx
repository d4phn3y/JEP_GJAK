import React, { useEffect, useState } from "react";
import axios from "axios";
import useLocalStorage from "../hooks/useLocalStorage";
import { useNavigate } from "react-router-dom";

function Donation() {
  const [donations, setDonations] = useState([]);
  const [userId] = useLocalStorage("user_id", null);
  const [loggedin] = useLocalStorage("loggedin", null);
  const [requests, setRequests] = useState([]);
  const [selectedRequestId, setSelectedRequestId] = useState("");
  const [quantity, setQuantity] = useState(1);
  const [submitting, setSubmitting] = useState(false);

  const navigate = useNavigate();

  // Merr listën e donacioneve të userit
  const fetchDonations = () => {
    axios
      .post("http://localhost/projektiphp/api/donations/all.php", {
        user_id: userId,
      })
      .then((res) => setDonations(res.data.donations || []))
      .catch((err) => console.log(err));
  };

  useEffect(() => {
    fetchDonations();
  }, [userId]);

  // Merr request-et aktive (për dropdown)
  useEffect(() => {
    axios
      .get("http://localhost/projektiphp/api/requests/all.php")
      .then((res) => setRequests(res.data.requests || []))
      .catch((err) => console.log(err));
  }, []);

  // ← RREGULLUAR: onSubmit merr event-in, jo pending si parametër
  const handleFinishDonation = async (e) => {
    e.preventDefault(); // ← KY MUNGONTE — pa këtë, faqja rifrekohet

    if (!selectedRequestId) {
      alert("Zgjidh një request!");
      return;
    }

    if (!quantity || quantity < 1) {
      alert("Quantity duhet të jetë të paktën 1.");
      return;
    }

    setSubmitting(true);

    try {
      await axios.post(
        "http://localhost/projektiphp/api/donations/create.php",
        {
          user_id: userId,
          request_id: selectedRequestId,
          quantity: quantity,
        },
        { headers: { "Content-Type": "application/json" } }
      );

      alert("Donacioni u krye me sukses! ❤️");
      setSelectedRequestId("");
      setQuantity(1);
      fetchDonations(); // ri-merr listën e re
    } catch (err) {
      console.error(err);
      alert("Ndodhi një gabim. Provo përsëri.");
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <div className="my-16 container mx-auto">
      <h1 className="text-4xl font-bold text-red-600 mb-10">Your Donations</h1>

      <div className="bg-white rounded-xl shadow-lg overflow-hidden border border-red-300">
        <table className="w-full">
          <thead>
            <tr className="bg-red-600 text-white text-left">
              <th className="p-4 w-16">#</th>
              <th className="p-4">Hospital Name</th>
              <th className="p-4 w-32">Quantity</th>
            </tr>
          </thead>

          <tbody>
            {donations?.length > 0 ? (
              donations.map((item, index) => (
                <tr
                  key={item.id}
                  className={`border-b hover:bg-gray-50 transition ${
                    index % 2 === 0 ? "bg-white" : "bg-red-50/20"
                  }`}
                >
                  <td className="p-4 font-semibold text-gray-700">
                    {index + 1}
                  </td>
                  <td className="p-4">{item.hospital_name}</td>
                  <td className="p-4 font-bold text-red-600">
                    {item.quantity}
                  </td>
                </tr>
              ))
            ) : (
              <tr>
                <td
                  colSpan={3}
                  className="text-center py-10 text-gray-500 text-lg"
                >
                  No donations yet.
                </td>
              </tr>
            )}
          </tbody>
        </table>
      </div>

      {loggedin && (
        <div className="mt-16 max-w-xl bg-white shadow-xl border-t-4 border-red-600 rounded-xl p-10 mx-auto">
          <h2 className="text-3xl font-semibold text-red-600 mb-6">
            Make a Donation
          </h2>

          {/* ← RREGULLUAR: onSubmit pret event, jo (pending) */}
          <form onSubmit={handleFinishDonation} className="flex flex-col gap-5">
            <div>
              <label className="block font-medium text-gray-700 mb-1">
                Select Request (Hospital)
              </label>
              <select
                value={selectedRequestId}
                onChange={(e) => setSelectedRequestId(e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
                required
              >
                <option value="">-- Zgjidh hospitalin --</option>
                {requests
                  .filter((r) => r.status !== "finished")
                  .map((r) => (
                    <option key={r.id} value={r.id}>
                      {r.hospital_name} ({r.category}) — mbetur: {r.remaining}
                    </option>
                  ))}
              </select>
            </div>

            <div>
              <label className="block font-medium text-gray-700 mb-1">
                Quantity
              </label>
              <input
                type="number"
                min="1"
                value={quantity}
                onChange={(e) => setQuantity(parseInt(e.target.value) || 1)}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none"
                required
              />
            </div>

            <button
              type="submit"
              disabled={submitting}
              className="w-full py-3 bg-red-600 text-white text-lg font-semibold rounded-lg hover:bg-red-700 transition shadow-md disabled:opacity-50"
            >
              {submitting ? "Duke dërguar..." : "Add Donation ❤️"}
            </button>
          </form>
        </div>
      )}
    </div>
  );
}

export default Donation;
