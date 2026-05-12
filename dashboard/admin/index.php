<?php 
session_start(); 
if(!isset($_SESSION['loggedin']) || $_SESSION['role_id'] != 1){ 
    header("Location: ../login.php"); 
    exit; 
    } 
include '../includes/header.php'; 
?> 
<h1 class="text-3xl font-bold p-10">Welcome Admin</h1> 