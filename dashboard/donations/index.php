<?php

include __DIR__ . "/../../vendor/autoload.php";
include '../includes/db.php';
include '../includes/header.php';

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
    <div class="max-w-5xl mx-auto">

        <div class="flex justify-end mb-4">
            <a href="../index.php" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">
                Dashboard
            </a>
        </div>

        <?php if (count($donations) > 0): ?>

        <div class="overflow-hidden rounded-xl shadow-xl border border-red-300">
            
            <table class="w-full text-left">
                <thead class="bg-red-600 text-white">
                    <tr>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">#</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Donor</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Blood Type</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Quantity</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Hospital</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Priority</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Status</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider text-sm">Donated At</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-red-100">

                    <?php foreach ($donations as $d): ?>

                    <tr class="hover:bg-red-50 transition">

                        <td class="px-5 py-3 text-gray-700 font-medium">
                            <?= $d->id ?>
                        </td>

                        <td class="px-5 py-3 text-gray-700 font-medium">
                            <?= $d->donor_name ?>
                        </td>

                        <td class="px-5 py-3">
                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full font-semibold text-sm">
                                <?= $d->blood_type ?>
                            </span>
                        </td>

                        <td class="px-5 py-3">
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full font-medium text-sm">
                                <?= $d->quantity ?> unit(s)
                            </span>
                        </td>

                        <td class="px-5 py-3 text-gray-700 font-medium">
                            <?= $d->hospital_name ?>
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
                            <span class="px-3 py-1 rounded-full font-semibold text-sm <?= $priorityColor[$d->priority] ?>">
                                <?= ucfirst($d->priority) ?>
                            </span>
                        </td>

                        <td class="px-5 py-3">
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                Completed
                            </span>
                        </td>

                        <td class="px-5 py-3 text-gray-700">
                            <?= date("M d, Y H:i", strtotime($d->created_at)) ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>

        <?php else: ?>
            <p class="text-center text-gray-600 mt-10 text-lg">No donations found.</p>
        <?php endif; ?>

    </div>
</section>

</body>
</html>
