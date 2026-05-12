<?php

include __DIR__ . "/../../../vendor/autoload.php";
include __DIR__ . "/../../includes/db.php";
include __DIR__ . "/../../includes/header.php";

$donations = $db->rows("
    SELECT 
        d.id,
        d.quantity,
        d.created_at,
        d.status,
        u.fullname AS donor_name,
        r.hospital_name,
        r.priority,
        c.name AS blood_type
    FROM donations d
    JOIN users u ON d.user_id = u.id
    JOIN requests r ON d.request_id = r.id
    JOIN categories c ON r.category_id = c.id
");

?>

<script src="https://cdn.tailwindcss.com"></script>

<section class="my-12">
    <div class="max-w-6xl mx-auto">

        <h2 class="text-2xl font-semibold mb-6">All Donations</h2>

        <div class="overflow-hidden rounded-xl shadow-xl border border-red-300">

            <table class="w-full text-left">
                <thead class="bg-red-600 text-white">
                    <tr>
                        <th class="px-5 py-3">ID</th>
                        <th class="px-5 py-3">Donor</th>
                        <th class="px-5 py-3">Blood Type</th>
                        <th class="px-5 py-3">Quantity</th>
                        <th class="px-5 py-3">Hospital</th>
                        <th class="px-5 py-3">Priority</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Donated At</th>
                        <th>#</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-red-100">

                    <?php foreach ($donations as $d): ?>
                    <tr>
                        <td class="px-5 py-3"><?= $d->id ?></td>
                        <td class="px-5 py-3"><?= $d->donor_name ?></td>
                        <td class="px-5 py-3"><?= $d->blood_type ?></td>
                        <td class="px-5 py-3"><?= $d->quantity ?> unit(s)</td>
                        <td class="px-5 py-3"><?= $d->hospital_name ?></td>
                        <td class="px-5 py-3"><?= ucfirst($d->priority) ?></td>
                        <td class="px-5 py-3">
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                Completed
                            </span>
                        </td>
                        <td class="px-5 py-3"><?= $d->created_at ?></td>
                        <td>
                            <a href="topdonor.php?user_id=<?= $d ->id ?>">Top Donors </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
