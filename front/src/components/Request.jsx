import { Link } from "react-router-dom";

function Request({ id, category, category_id, hospital_name, quantity, remaining }) {
  const bloodType = category || `Category ${category_id}`;
  const units = remaining ?? quantity;

  return (
    <div className="w-full max-w-md p-5 bg-white border border-red-300 rounded-lg shadow-md">
      <div className="flex items-center justify-between mb-3">
        <span className="text-sm font-medium text-red-600">
          Request ID: {id}
        </span>

        <span className="px-2 py-1 text-xs font-semibold text-red-700 bg-red-200 rounded-full">
          {bloodType}
        </span>
      </div>

      <div>
        <Link to={`/item/${id}`} className="text-lg font-bold text-gray-800">
          {hospital_name}
        </Link>

        <p className="mt-2 text-gray-600">
          This hospital is requesting blood type{" "}
          <span className="font-semibold text-red-600">{bloodType}</span>{" "}
          to support patients in need.
        </p>
      </div>

      <div className="flex items-center justify-between mt-4">
        <div className="text-gray-700 font-medium">
          Needed units: <span className="text-red-600">{units}</span>
        </div>

        <Link
          to={`/item/${id}`}
          className="px-4 py-2 text-white bg-red-600 rounded-md hover:bg-red-700 transition"
        >
          Donate
        </Link>
      </div>
    </div>
  );
}

export default Request;