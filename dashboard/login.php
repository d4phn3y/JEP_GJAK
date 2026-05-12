<?php
session_start();

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit;
}

include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Blood Donation</title>
    <link rel="stylesheet" href="assets/css/output.css">
</head>

<body class="bg-gray-100">
    <header class="py-10">
        <h1 class="text-center text-4xl font-bold text-red-600">Blood Donation</h1>
        <p class="text-center text-gray-600 mt-2">Login to continue</p>
    </header>

    <section class="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Login</h2>

        <?php
        if(isset($_POST['login_btn'])) {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $errors = [];

            if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Enter a valid email address!";
            }

            if(empty($password)) {
                $errors[] = "Password cannot be empty!";
            }

            if(count($errors) === 0) {
                $user = $db->run("SELECT * FROM users WHERE email = ?", [$email])->fetch();

                if($user) {
                    if(password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['role_id'] = $user['role_id'];
                        $_SESSION['loggedin'] = true;

                        switch($user['role_id']) {
                            case 1:
                                header("Location: ./index.php");
                                exit;
                            case 2:
                                header("Location: ./index.php");
                                exit;
                            case 3:
                                header("Location: ./index.php");
                                exit;
                            default:
                                header("Location: index.php");
                                exit;
                        }
                        
                    } else {
                        $errors[] = "Invalid password!";
                    }
                } else {
                    $errors[] = "User does not exist!";
                }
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
        }
        ?>

        <form method="POST" action="">

            <div class="mb-4">
                <label class="block text-gray-700 font-medium" for="emailAddress">Email Address</label>
                <input id="emailAddress" type="email" name="email" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium" for="password">Password</label>
                <input id="password" type="password" name="password" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <button type="submit" name="login_btn" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition">
                Login
            </button>

            <p class="text-center text-gray-600 mt-6">
                Don't have an account?
                <a href="register.php" class="text-red-600 font-medium hover:underline">Register</a>
            </p>
        </form>

    </section>

</body>
</html>
