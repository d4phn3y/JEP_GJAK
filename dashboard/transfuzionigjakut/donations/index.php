<?php
include __DIR__ . "/../../../vendor/autoload.php";
include '../../includes/db.php';
include '../../includes/header.php';

$donations = $db->rows("SELECT * FROM donations");

foreach ($donations as $d) {

    $user = $db->row("SELECT fullname FROM users WHERE id = ?", [$d->user_id]);
    $d->donor_name = $user ? $user->fullname : 'Unknown';

    $req = $db->row("SELECT hospital_name, priority, category_id, status FROM requests WHERE id = ?", [$d->request_id]);

    $d->hospital_name = $req ? $req->hospital_name : 'Unknown Hospital';
    $d->priority = $req ? $req->priority : 'low';
    $d->status = $req ? $req->status : 'pending';  

    if ($req) {
        $cat = $db->row("SELECT name FROM categories WHERE id = ?", [$req->category_id]);
        $d->blood_type = $cat ? $cat->name : 'Unknown';
    } else {
        $d->blood_type = "Unknown";
    }
}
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
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-red-100">

                    <?php foreach($donations as $d): ?>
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
                    </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>

    </div>
</section>
