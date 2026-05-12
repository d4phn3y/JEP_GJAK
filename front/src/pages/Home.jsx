import axios from 'axios'
import React, { useEffect, useState } from 'react'
import Request from "../components/Request";
import { Link } from 'react-router-dom'
import { FiSearch, FiFilter } from "react-icons/fi"

function Home() {
  const [requests, setRequests] = useState()
  const [categories, setCategories] = useState()   
  const [category, setCategory] = useState("")
  const [search, setSearch] = useState("")


  useEffect(() => {
    axios.get(`http://localhost/projektiphp/api/requests/all.php`)
    .then(response => setRequests(response.data.requests))

    axios.get(`http://localhost/projektiphp/api/categories/all.php`)
    .then(response => setCategories(response.data.categories))
  }, [])


  useEffect(() => {
    if (category === "") return
    axios.post(`http://localhost/projektiphp/api/requests/all.php`, { category_id: category })
    .then(response => setRequests(response.data.requests))
  }, [category])


  const handleSearch = (event) => {
    if (event.key === "Enter") {
      setSearch(event.target.value)
    }
  }


  useEffect(() => {
    if (search === "") return
    axios.post(`http://localhost/projektiphp/api/requests/all.php`, { search: search })
    .then(response => setRequests(response.data.requests))
  }, [search])

  return (
    <div className="my-12 container mx-auto">
      <div className="flex items-center justify-between mb-8">
        <div className="flex items-center gap-3 w-[400px] bg-white border border-gray-300 rounded-lg px-3 py-2 shadow-sm">
          <FiSearch className="text-red-600 text-xl" />
          <input type="search" onKeyUp={handleSearch} placeholder="Search by hospital name..." className="w-full outline-none bg-transparent"/>
          <Link to="/" reloadDocument className="text-sm text-red-600 hover:underline">
            Clear
          </Link>
        </div>

        <div className="flex items-center gap-3">
          <div className="flex items-center gap-2 bg-white border border-gray-300 rounded-lg px-3 py-2 shadow-sm">
            <FiFilter className="text-red-600 text-xl" />
            <select className="outline-none bg-transparent" onChange={(event) => setCategory(event.target.value)}>
              <option value="">Filter by blood type</option>
              {categories && categories.map(category => (
                <option key={category.id} value={category.id}>
                  {category.name}
                </option>
              ))}
            </select>
          </div>

          <Link to="/" reloadDocument className="text-sm text-red-600 hover:underline">
            Clear
          </Link>
        </div>
      </div>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {requests &&
  requests
    .filter(request => Number(request.remaining ?? request.quantity) > 0)
    .map(request => (
      <div key={request.id} className="w-full max-w-md p-5 bg-white border border-red-300 rounded-lg shadow-md">
        <div className="flex items-center justify-between mb-3">
          <span className="text-sm font-medium text-red-600">
            Request ID: {request.id}
          </span>

          <span className="px-2 py-1 text-xs font-semibold text-red-700 bg-red-200 rounded-full">
            {request.category}
          </span>
        </div>

        <div>
          <Link to={`/item/${request.id}`} className="text-lg font-bold text-gray-800">
            {request.hospital_name}
          </Link>

          <p className="mt-2 text-gray-600">
            This hospital is requesting blood units to support patients in need.
          </p>
        </div>

        <div className="flex items-center justify-between mt-4">
          <div className="text-gray-700 font-medium">
            Needed units:{" "}
            <span className="text-red-600">
              {request.remaining ?? request.quantity}
            </span>
          </div>

          <Link
            to={`/item/${request.id}`}
            className="px-4 py-2 text-white bg-red-600 rounded-md hover:bg-red-700 transition"
          >
            Donate
          </Link>
        </div>
      </div>
    ))}
      </div>
    </div>
  )
}

export default Home
