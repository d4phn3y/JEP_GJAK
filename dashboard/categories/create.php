<?php
include '../includes/db.php';
include '../includes/header.php';
?>

    <section class="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500 mt-40">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">New Category</h2>

        <?php
        if(isset($_POST['submit_btn'])) {

            $category = $_POST['category'];

            $errors = [];

            if(empty($category) || strlen($category) <1) {
                $errors[] = "Category should not be empty!";
            }

            if(count($errors) === 0) {

                if($db->insert('categories', ['name' => $category])) {
                    header('Location: index.php');
                } else {
                    $errors[] = "Something went wrong while adding new category";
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
                <label class="block text-gray-700 font-medium" for="emailAddress">Category name</label>
                <input id="category" type="text" name="category" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
            </div>

            <button type="submit" name="submit_btn" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition">Submit</button>

            <p class="text-center text-gray-600 mt-6">
                <a href="index.php" class="text-red-600 font-medium hover:underline">Back</a>
            </p>
        </form> 
    </section>
</body>
</html>
