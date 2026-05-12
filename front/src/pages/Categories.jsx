import React, { useEffect, useState } from "react";
import axios from "axios";
import { Link } from "react-router-dom";

function Categories() {
  const [categories, setCategories] = useState([]);

  useEffect(() => {
    fetchCategories();
  }, []);

  const fetchCategories = async () => {
    try {
      const response = await axios.get(
        "http://localhost/projektiphp/api/categories/all.php"
      );

      setCategories(response.data.categories || []);
    } catch (error) {
      console.log("Error fetching categories:", error);
    }
  };

  const handleDelete = async (id) => {
    const confirmDelete = window.confirm("Are you sure?");
    if (!confirmDelete) return;

    try {
      await axios.delete(
        `http://localhost/projektiphp/api/categories/delete.php?id=${id}`
      );

      fetchCategories();
    } catch (error) {
      console.log("Error deleting category:", error);
    }
  };

  return (
    <section className="my-12 px-4">
      <div className="max-w-4xl mx-auto">
        <div className="flex justify-end mb-4 gap-4">
          <Link
            to="/dashboard"
            className="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition"
          >
            Dashboard
          </Link>

          <Link
            to="/categories/new"
            className="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition"
          >
            + New Category
          </Link>
        </div>

        {categories.length > 0 ? (
          <div className="overflow-hidden rounded-xl shadow-xl border border-red-300 bg-white">
            <table className="w-full text-left">
              <thead className="bg-red-600 text-white">
                <tr>
                  <th className="w-[150px] px-5 py-3 font-semibold uppercase tracking-wider">
                    #
                  </th>
                  <th className="px-5 py-3 font-semibold uppercase tracking-wider">
                    Name
                  </th>
                  <th className="px-5 py-3"></th>
                </tr>
              </thead>

              <tbody className="bg-white divide-y divide-red-100">
                {categories.map((category) => (
                  <tr key={category.id} className="hover:bg-red-50 transition">
                    <td className="px-5 py-3 text-gray-700">
                      {category.id}
                    </td>

                    <td className="px-5 py-3 text-gray-700">
                      {category.name}
                    </td>

                    <td className="px-5 py-3 flex gap-4">
                      <Link
                        to={`/categories/edit/${category.id}`}
                        className="text-blue-600 hover:text-blue-800 font-medium underline"
                      >
                        Edit
                      </Link>

                      <button
                        onClick={() => handleDelete(category.id)}
                        className="text-red-600 hover:text-red-800 font-medium underline"
                      >
                        Delete
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        ) : (
          <p className="text-center text-gray-600 mt-10 text-lg">
            No categories found.
          </p>
        )}
      </div>
    </section>
  );
}

export default Categories;