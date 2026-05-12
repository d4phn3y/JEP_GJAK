import { BrowserRouter, Routes, Route } from "react-router-dom";

import Home from "./pages/Home";
import Login from "./pages/Login";
import Register from "./pages/Register";
import Donation from "./pages/Donation";
import Dashboard from "./pages/Dashboard";
import Categories from "./pages/Categories";
import Item from "./pages/Item";
import Requests from "./pages/Requests";
import NewRequest from "./pages/NewRequest";
import EditRequest from "./pages/EditRequest";

import Header from "./components/Header";

function App() {
  return (
    <BrowserRouter>
      <Header />

      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/item/:id" element={<Item />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/donation" element={<Donation />} />
        <Route path="/dashboard" element={<Dashboard />} />
        <Route path="/categories" element={<Categories />} />
        <Route path="/requests" element={<Requests />} />
        <Route path="/requests/new" element={<NewRequest />} />
        <Route path="/requests/edit/:id" element={<EditRequest />} />
        
      </Routes>
    </BrowserRouter>
  );
}

export default App;