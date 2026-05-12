import React, { useEffect, useState } from "react";
import axios from "axios";
import { Link } from "react-router-dom";
import Request from "../components/Request";

function Requests() {
  const [requests, setRequests] = useState([]);

  useEffect(() => {
    fetchRequests();
  }, []);

  const fetchRequests = async () => {
    try {
      const response = await axios.get(
        "http://localhost/projektiphp/api/requests/all.php"
      );

      setRequests(response.data.requests || []);
    } catch (error) {
      console.error("Error fetching requests:", error);
    }
  };

  return (
    <section className="my-12 px-4">
      <div className="container mx-auto">
        <div className="flex justify-end mb-8 gap-4">
          <Link
            to="/dashboard"
            className="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition"
          >
            Dashboard
          </Link>

          <Link
            to="/requests/new"
            className="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition"
          >
            New Blood Request
          </Link>
        </div>

        {requests.length > 0 ? (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {requests
              .filter((request) => Number(request.remaining ?? request.quantity) > 0)
              .map((request) => (
                <Request key={request.id} {...request} />
              ))}
          </div>
        ) : (
          <p className="text-center text-gray-600 mt-10 text-lg">
            No blood requests found.
          </p>
        )}
      </div>
    </section>
  );
}

export default Requests;