<?php
session_start();

if(isset($_SESSION['loggedin']) && ($_SESSION['loggedin'] == true)) {
    header('Location: index.php');
}

include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Blood Donate</title>
    <link type="text/css" rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-gray-100">

    <header class="py-10">
        <h1 class="text-center text-4xl font-bold text-red-600">Blood Donation</h1>
        <p class="text-center text-gray-600 mt-2">Create your account to continue</p>
    </header>

    <section class="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Register</h2>

        <?php
        if(isset($_POST['register_btn'])) {
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $repeat_password = $_POST['repeat_password'];
            

            $errors = [];

            if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Enter a valid email address!";
            }

            if(empty($password) || empty($repeat_password) || ($password !== $repeat_password)) {
                $errors[] = "Passwords do not match!";
            }

            if(count($errors) > 0) {
                echo "<div class='mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg'>";
                echo "<ul class='list-disc ml-5'>";
                foreach($errors as $error) {
                    echo "<li>$error</li>";
                }
                echo "</ul>";
                echo "</div>";
            }

            if(count($errors) === 0) {
                $user = [
                    'fullname' => $fullname,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_BCRYPT ),
                    'role_id' => 2
                ];

                if($db->insert('users', $user)) {
                    header('Location: login.php');
                } else {
                    echo "<p class='text-red-600 font-medium mt-4'>Something went wrong. Try again!</p>";
                }
            }
        }
        ?>

        <form method="POST" action="">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium" for="fullname">Full Name</label>
                <input id="fullname" type="text" name="fullname" class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium" for="emailAddress">Email Address</label>
                <input id="emailAddress" type="email" name="email" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium" for="password">Password</label>
                <input id="password" type="password" name="password" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium" for="passwordConfirmation">Confirm Password</label>
                <input id="passwordConfirmation" type="password" name="repeat_password" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <button type="submit" name="register_btn" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition">
                Create Account
            </button>

            <p class="text-center text-gray-600 mt-6">
                Already have an account?
                <a href="login.php" class="text-red-600 font-medium hover:underline">Login</a>
            </p>
        </form>

    </section>

</body>
</html>
