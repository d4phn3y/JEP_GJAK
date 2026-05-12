<?php
include '../includes/db.php';
include '../includes/header.php';

// 1. Kontrollo nëse ka ID
if(!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];


$request = $db->row("SELECT * FROM requests WHERE id = ?", [$id]);

if(!$request) {
    header('Location: index.php');
    exit;
}


$categories = $db->rows("SELECT * FROM categories");
?>

<section class="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500 mt-40">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Update Request</h2>

<?php

if(isset($_POST['submit_btn'])) {

    $cat_id = $_POST['category_id'];
    $quantity = $_POST['quantity'];
    $hospital = $_POST['hospital_name'];
    $priority = $_POST['priority'];

    $errors = [];

    if(empty($cat_id)) $errors[] = "Blood Type is required!";
    if(empty($quantity) || $quantity < 1) $errors[] = "Quantity must be at least 1!";
    if(empty($hospital)) $errors[] = "Hospital name is required!";
    if(empty($priority)) $errors[] = "Priority is required!";

    if(count($errors) === 0) {

        if($db->update("requests", [
            "category_id" => $cat_id,
            "quantity" => $quantity,
            "hospital_name" => $hospital,
            "priority" => $priority
        ], ["id" => $id])) {

            header("Location: index.php");
            exit;

        } else {
            $errors[] = "Something went wrong while updating request!";
        }
    }

    if(!empty($errors)) {
        echo "<div class='mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg'>";
        echo "<ul class='list-disc ml-5'>";
        foreach($errors as $e) echo "<li>$e</li>";
        echo "</ul></div>";
    }
}
?>


<form method="POST" action="">

    <div class="mb-4">
        <label class="block text-gray-700 font-medium">Blood Type</label>
        <select name="category_id" class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400" required>
            <option value="">Select blood type</option>

            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat->id ?>" 
                    <?= $cat->id == $request->category_id ? "selected" : "" ?>>
                    <?= $cat->name ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium">Quantity</label>
        <input type="number" name="quantity" min="1" value="<?= $request->quantity ?>" class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400" />
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium">Hospital Name</label>
        <input type="text" name="hospital_name" value="<?= $request->hospital_name ?>" class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400" />
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-medium">Priority</label>
        <select name="priority" 
                class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400">
            <option value="low"      <?= $request->priority == "low" ? "selected" : "" ?>>Low</option>
            <option value="medium"   <?= $request->priority == "medium" ? "selected" : "" ?>>Medium</option>
            <option value="high"     <?= $request->priority == "high" ? "selected" : "" ?>>High</option>
            <option value="critical" <?= $request->priority == "critical" ? "selected" : "" ?>>Critical</option>
        </select>
    </div>

    <button type="submit" name="submit_btn" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition">
        Update
    </button>

    <p class="text-center text-gray-600 mt-6">
        <a href="index.php" class="text-red-600 font-medium hover:underline">Back</a>
    </p>
</form>

</section>

</body>
</html>
