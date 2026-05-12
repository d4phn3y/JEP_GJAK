<?php

include __DIR__ . "/../../vendor/autoload.php";
include '../includes/db.php';
include '../includes/header.php';

$requests = $db->rows("SELECT * FROM requests"); 

foreach ($requests as $req) {

    $cat = $db->row("SELECT name FROM categories WHERE id = ?", [$req->category_id]);
    $req->category = $cat ? $cat->name : "Unknown";

    $totalDonated = $db->row("
        SELECT SUM(quantity) AS donated 
        FROM donations 
        WHERE request_id = ?
    ", [$req->id]);

    $donated = $totalDonated->donated ?? 0;

    $req->remaining = $req->quantity - $donated;

    if ($req->remaining <= 0) {
        $req->status = "finished";
    } else {
        $req->status = "pending";
    }
}

if(isset($_GET['action']) && ($_GET['action'] == 'delete')) {
    $id = $_GET['id'];
    if($db->delete('requests', ['id' => $id], $limit = 1)) {
        header('Location: index.php');
        exit;
    }
}

?>
<script src="https://cdn.tailwindcss.com"></script>

<section class="my-12"> 
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-end mb-4">
            <a href="../index.php" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">
                Dashboard
            </a>
            &nbsp;&nbsp;&nbsp;&nbsp;
            <a href="create.php" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">
                New Blood Request
            </a>
        </div>

        <?php if(count($requests) > 0): ?>
        
        <div class="overflow-hidden rounded-xl shadow-xl border border-red-300">
            
            <table class="w-full text-left">
                <thead class="bg-red-600 text-white">
                    <tr>
                        <th class="px-5 py-3">#</th>
                        <th class="px-5 py-3">Blood Type</th>
                        <th class="px-5 py-3">Remaining</th>
                        <th class="px-5 py-3">Location</th>
                        <th class="px-5 py-3">Priority</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Requested At</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-red-100">

                    <?php foreach($requests as $request): ?>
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
                            <?php if ($request->remaining > 0): ?>
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                                    <?= $request->remaining ?> unit(s)
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                    0 (Completed)
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-5 py-3 text-gray-700 font-medium">
                            <?= $request->hospital_name ?>
                        </td>

                        <td class="px-5 py-3">
                            <?php
                                $priorityColor = [
                                    'low' => 'bg-green-100 text-green-700',
                                    'medium' => 'bg-yellow-100 text-yellow-700',
                                    'high' => 'bg-orange-100 text-orange-700',
                                    'critical' => 'bg-red-100 text-red-700'
                                ];
                            ?>
                            <span class="px-3 py-1 rounded-full font-semibold text-sm <?= $priorityColor[$request->priority] ?>">
                                <?= ucfirst($request->priority) ?>
                            </span>
                        </td>

                        <td class="px-5 py-3">
                            <?php if ($request->status === "finished"): ?>
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                    Finished
                                </span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-semibold">
                                    Pending
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-5 py-3 text-gray-700">
                            <?= date("M d, Y H:i", strtotime($request->created_at)) ?>
                        </td>

                        <td class="px-5 py-3 flex gap-4">
                            <a href="edit.php?id=<?= $request->id ?>" class="text-blue-600 hover:text-blue-800 font-medium underline">Edit</a>
                            <a href="?action=delete&id=<?= $request->id ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800 font-medium underline">Delete</a>
                        </td>

                    </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>

        <?php else: ?>
            <p class="text-center text-gray-600 mt-10 text-lg">No blood requests found.</p>
        <?php endif; ?>

    </div>
</section>

</body>
</html>