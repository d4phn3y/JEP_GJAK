<?php

include __DIR__ . "/../../includes/db.php";
include __DIR__ . "/../../includes/header.php";

if (!isset($_GET['request_id'])) {
    die("Invalid request ID.");
}

$request_id = $_GET['request_id'];

$request = $db->row("
    SELECT r.*, c.name AS blood_type 
    FROM requests r 
    LEFT JOIN categories c ON r.category_id = c.id
    WHERE r.id = ?
", [$request_id]);

if (!$request) {
    die("Request not found.");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $quantity = intval($_POST['quantity']);

    if ($quantity < 1) {
        $errors[] = "Quantity must be at least 1.";
    }
    $totalDonated = $db->row("
        SELECT SUM(quantity) AS donated 
        FROM donations 
        WHERE request_id = ?
    ", [$request_id]);

    $alreadyDonated = $totalDonated->donated ?? 0;

    $remaining = $request->quantity - $alreadyDonated;

    if ($remaining <= 0) {
        $errors[] = "This request is already fully donated.";
    }

    if ($quantity > $remaining) {
        $errors[] = "You can only donate up to $remaining unit(s).";
    }

    if (empty($errors)) {

        $donor_id = $_SESSION['user_id'];

        $db->insert("donations", [
            "user_id"    => $donor_id,
            "request_id" => $request->id,
            "quantity"   => $quantity,
            "status"     => "completed",
            "created_at" => date("Y-m-d H:i:s")
        ]);

        $newRemaining = $remaining - $quantity;

        if ($newRemaining <= 0) {
            $db->update("requests", 
                ["quantity" => 0, "status" => "finished"], 
                ["id" => $request_id]
            );
        } else {
            $db->update("requests", 
                ["quantity" => $newRemaining], 
                ["id" => $request_id]
            );
        }

        header("Location: index.php");
        exit;
    }
}

?>
<!DOCTYPE html>
<html>
<body>

<section class="max-w-xl mx-auto p-8 bg-white shadow-lg rounded-xl border-t-4 border-red-500 mt-40">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Donate for Request</h2>

    <div class="mb-6 bg-red-50 border border-red-200 p-4 rounded-lg">

        <?php
        $totalDonated = $db->row("SELECT SUM(quantity) AS donated FROM donations WHERE request_id = ?", [$request_id]);

        $alreadyDonated = $totalDonated->donated ?? 0;
        $remaining = $request->quantity - $alreadyDonated;
        ?>

        <p><strong>Blood Type:</strong> <?= $request->blood_type ?></p>
        <p><strong>Hospital:</strong> <?= $request->hospital_name ?></p>
        <p><strong>Initial Requested:</strong> <?= $request->quantity ?></p>
        <p><strong>Already Donated:</strong> <?= $alreadyDonated ?></p>
        <p><strong>Remaining:</strong> <?= $remaining ?></p>
        <p><strong>Priority:</strong> <?= ucfirst($request->priority) ?></p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc ml-5">
                <?php foreach($errors as $err): ?>
                    <li><?= $err ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        
        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Quantity to Donate</label>
            <input type="number" name="quantity" min="1" max="<?= $remaining ?>" required class="w-full mt-2 px-4 py-2 rounded-lg border focus:ring-2 focus:ring-red-400">
        </div>

        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg text-lg font-semibold transition">
            Submit Donation
        </button>

        <p class="text-center text-gray-600 mt-6">
            <a href="index.php" class="text-red-600 font-medium hover:underline">Back</a>
        </p>

    </form>
</section>

</body>
</html>
