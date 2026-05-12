<?php

include __DIR__ . "/../../../vendor/autoload.php";
include __DIR__ . "/../../includes/db.php";
include __DIR__ . "/../../includes/header.php";

$categories = $db->rows("SELECT * FROM categories");

$selectedCategory = $_GET['category'] ?? null;

if ($selectedCategory) {
    $requests = $db->rows("
        SELECT * FROM requests 
        WHERE category_id = ? AND status = 'pending'
    ", [$selectedCategory]);
} else {
    $requests = $db->rows("SELECT * FROM requests WHERE status = 'pending'");
}

$catMap = [];
foreach ($categories as $cat) {
    $catMap[$cat->id] = $cat->name;
}

foreach ($requests as $req) {
    $req->category = $catMap[$req->category_id] ?? "Unknown";
}

?>
<script src="https://cdn.tailwindcss.com"></script>


<div id="categoryModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-xl w-[350px]">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Select Blood Type</h2>

        <form id="categoryForm">
            <select name="category" id="categorySelect"
                class="w-full p-2 border rounded-lg mb-4" required>
                <option value="">-- Choose blood type --</option>

                <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat->id ?>"><?= $cat->name ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">
                Continue
            </button>
        </form>
    </div>
</div>

<script>

window.onload = function () {
    const url = new URL(window.location.href);
    document.getElementById("categoryModal").style.display = 
        url.searchParams.get("category") ? "none" : "flex";
};

document.getElementById("categoryForm").addEventListener("submit", function(e) {
    e.preventDefault();
    let cat = document.getElementById("categorySelect").value;
    if (cat !== "") window.location.href = "?category=" + cat;
});
</script>


<section class="my-12"> 
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-end mb-4">
            <a href="../../index.php" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">
                Dashboard
            </a>
        </div>

        <?php if(count($requests) > 0): ?>

        <div class="overflow-hidden rounded-xl shadow-xl border border-red-300">
            
            <table class="w-full text-left">
                <thead class="bg-red-600 text-white">
                    <tr>
                        <th class="w-[70px] px-5 py-3 font-semibold uppercase tracking-wider text-sm">#</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Blood Type</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Remaining</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Hospital</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Priority</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Requested At</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-red-100">

                    <?php foreach($requests as $request): ?>

                    <?php
                    $totalDonated = $db->row("SELECT SUM(quantity) AS donated FROM donations WHERE request_id = ?", [$request->id]);

                    $donated = $totalDonated->donated ?? 0;

                    $remaining = $request->quantity - $donated;

                    if ($remaining <= 0) continue; 
                    ?>

                    <tr class="hover:bg-red-50 transition">

                        <td class="px-5 py-3 text-gray-700 font-medium">
                            <?= $request->id ?>
                        </td>

                        <td class="px-5 py-3">
                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full font-semibold text-sm">
                                <?= $request->category ?>
                            </span>
                        </td>

                        <td class="px-5 py-3">
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                                <?= $remaining ?> unit(s)
                            </span>
                        </td>

                        <td class="px-5 py-3 text-gray-700 font-medium">
                            <?= $request->hospital_name ?>
                        </td>

                        <td class="px-5 py-3">
                            <?php
                                $priorityColor = [
                                    'low'      => 'bg-green-100 text-green-700',
                                    'medium'   => 'bg-yellow-100 text-yellow-700',
                                    'high'     => 'bg-orange-100 text-orange-700',
                                    'critical' => 'bg-red-100 text-red-700'
                                ];
                            ?>
                            <span class="px-3 py-1 rounded-full font-semibold text-sm <?= $priorityColor[$request->priority] ?>">
                                <?= ucfirst($request->priority) ?>
                            </span>
                        </td>

                        <td class="px-5 py-3 text-gray-700">
                            <?= date("M d, Y H:i", strtotime($request->created_at)) ?>
                        </td>

                        <td class="px-5 py-3">

                        <?php if ($remaining > 0): ?>
                            <a href="create.php?request_id=<?= $request->id ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:bg-red-700 hover:shadow-md transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add Donation
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400 italic text-sm">Completed</span>
                        <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="text-center text-gray-600 mt-10 text-lg">No requests found for this blood type.</p>
        <?php endif; ?>
    </div>
</section>

</body>
</html>
