import React, { useEffect, useState } from "react";
import axios from "axios";
import { Line } from "react-chartjs-2";
import {
  Chart as ChartJS,
  LineElement,
  CategoryScale,
  LinearScale,
  PointElement,
} from "chart.js";

ChartJS.register(LineElement, CategoryScale, LinearScale, PointElement);

function Dashboard() {
  const [data, setData] = useState(null);

  useEffect(() => {
    axios
      .get("http://localhost/projektiphp/api/dashboard/stats.php")
      .then((res) => setData(res.data))
      .catch((err) => console.log(err));
  }, []);

  if (!data) return <p className="text-center mt-10">Loading...</p>;

  const chartData = {
    labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
    datasets: [
      {
        label: "Blood Donations",
        data: data.donations,
        borderColor: "#dc2626",
        borderWidth: 3,
        tension: 0.4,
      },
      {
        label: "Blood Requests",
        data: data.requests,
        borderColor: "#2563eb",
        borderWidth: 3,
        tension: 0.4,
      },
    ],
  };

  return (
    <div className="container mx-auto my-12">

      <div className="flex gap-4 mb-12">

        <div className="w-1/3 border p-6 rounded">
          <h2 className="text-xl font-bold">Categories</h2>
          <p>{data.counts.categories}</p>
        </div>

        <div className="w-1/3 border p-6 rounded">
          <h2 className="text-xl font-bold">Requests</h2>
          <p>{data.counts.requests}</p>
        </div>

        <div className="w-1/3 border p-6 rounded">
          <h2 className="text-xl font-bold">Donations</h2>
          <p>{data.counts.donations}</p>
        </div>

      </div>

      <Line data={chartData} />

    </div>
  );
}

export default Dashboard;