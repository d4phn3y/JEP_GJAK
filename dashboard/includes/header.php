

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['loggedin']) && ($_SESSION['loggedin'] !== true)){
    header('Location: /projektiphp/dashboard/login.php');
}

if(isset($_GET['action']) && ($_GET['action'] == 'logout')) {
    unset($_SESSION['user_id']);
    unset($_SESSION['email']);
    unset($_SESSION['loggedin']);

    header('Location: /projektiphp/dashboard/login.php');
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Dashboard</title>
    <link rel="stylesheet" href="/projektiphp/dashboard/assets/css/output.css">

</head>

<body class="bg-gray-100">

    <nav class="bg-white border-b border-red-400 shadow-sm">
    <div class="max-w-7xl mx-auto py-3 flex items-center justify-between">

        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white font-bold">
                BD
            </div>
            <span class="text-lg font-semibold text-gray-800">Blood Donation</span>
        </div>

        <div class="hidden md:flex items-center gap-8">
            <?php if(isset($_SESSION['role_id'])): ?>

                <?php if($_SESSION['role_id'] == 1): ?>
                    <a href="/projektiphp/dashboard/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Dashboard</a>
                    <a href="/projektiphp/dashboard/admin/donations/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Donations</a>
                    <a href="/projektiphp/dashboard/requests/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Requests</a>
                    <a href="/projektiphp/dashboard/categories/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Categories</a>


                <?php elseif($_SESSION['role_id'] == 2): ?>
                <a href="/projektiphp/dashboard/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Dashboard</a>
                <a href="/projektiphp/dashboard/donor/donations/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">My Donations</a>
                <a href="/projektiphp/dashboard/donor/requests/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Requests</a>


                <?php elseif($_SESSION['role_id'] == 3): ?>
                <a href="/projektiphp/dashboard/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Dashboard</a>
                <a href="/projektiphp/dashboard/requests/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Requests</a>
                <a href="/projektiphp/dashboard/transfuzionigjakut/donations/index.php" class="text-gray-700 hover:text-red-600 transition font-medium">Donations</a>

                
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-6 mt-4 lg:mt-0">

            <a href="?action=logout" onclick="return confirm('Are you sure?')" class="hidden mx-4 text-black transition-colors duration-900 transform lg:block dark:text-gray-200 hover:text-red-600 dark:hover:text-black focus:text-gray-700 dark:focus:text-black focus:outline-none">
                Logout
            </a>

            <a href="#" class="flex items-center focus:outline-none" aria-label="toggle profile dropdown">
                <div class="w-8 h-8 overflow-hidden border-2 border-red-500 rounded-full">
                    <img src="https://cdn-icons-png.flaticon.com/512/9131/9131529.png" class="object-cover w-full h-full" alt="avatar">
                </div>
                <h3 class="mx-2 text-gray-700 dark:text-gray-200 lg:hidden">
                    User
                </h3>
            </a>
        </div>
    </div>
</nav>

