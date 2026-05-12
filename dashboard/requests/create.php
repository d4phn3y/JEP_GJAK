<?php
include '../includes/db.php';
include '../includes/header.php';

$categories = $db->rows("SELECT * FROM categories");

?>

<section class="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500 mt-40">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">New Blood Request</h2>

    <?php
    if(isset($_POST['submit_btn'])) {

        $category_id   = $_POST['category_id'];
        $hospital_name = $_POST['hospital_name']; 
        $quantity      = $_POST['quantity'];
        $priority      = $_POST['priority'];

        $errors = [];

        if(empty($category_id)) $errors[] = "Please select a blood type.";
        if(empty($hospital_name)) $errors[] = "Location is required.";
        if($quantity < 1) $errors[] = "Quantity must be at least 1.";
        if(empty($priority)) $errors[] = "Please select priority.";

        if(count($errors) === 0) {

            if($db->insert('requests', [
                'category_id'   => $category_id,
                'hospital_name' => $hospital_name,
                'quantity'      => $quantity,
                'priority'      => $priority
            ])) {
                header('Location: index.php');
                exit;
            } else {
                $errors[] = "Something went wrong while adding the blood request.";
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
            <label class="block text-gray-700 font-medium">Blood Type</label>
            <select name="category_id" class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" required>
                <option value="">-- Select Blood Type --</option>

                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat->id ?>"><?= $cat->name ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Location</label>
            <input type="text" name="hospital_name" placeholder="Enter request location" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Quantity Needed (units)</label>
            <input type="number" name="quantity" min="1" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" />
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Priority</label>
            <select name="priority" class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400 focus:border-red-400 outline-none" required>
                <option value="">-- Select Priority --</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>
        </div>

        <button type="submit" name="submit_btn" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition">
            Create Blood Request
        </button>

        <p class="text-center text-gray-600 mt-6">
            <a href="index.php" class="text-red-600 font-medium hover:underline">Back</a>
        </p>
    </form>
</section>

</body>
</html>