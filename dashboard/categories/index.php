<?php

include __DIR__ . "/../../vendor/autoload.php";
include '../includes/db.php';
include '../includes/header.php';

$categories = $db->rows("SELECT * FROM categories"); 

if(isset($_GET['action']) && ($_GET['action'] == 'delete')) {
    $id = $_GET['id'];

    if($db->delete('categories', ['id' => $id], $limit = 1)) {
        header('Location: index.php');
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
            &nbsp;&nbsp;  &nbsp;&nbsp;
            <a href="create.php" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 transition">
                + New Category
            </a>
        </div>

        <?php if(count($categories) > 0): ?>
        
        <div class="overflow-hidden rounded-xl shadow-xl border border-red-300">
            
            <table class="w-full text-left">
                <thead class="bg-red-600 text-white">
                    <tr>
                        <th class="w-[150px] px-5 py-3 font-semibold uppercase tracking-wider">#</th>
                        <th class="px-5 py-3 font-semibold uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-red-100">
                    <?php foreach($categories as $category): ?>
                    <tr class="hover:bg-red-50 transition">
                        <td class="px-5 py-3 text-gray-700"><?= $category->id ?></td>
                        <td class="px-5 py-3 text-gray-700"><?= $category->name ?></td>

                        <td class="px-5 py-3 flex gap-4">
                            <a href="edit.php?id=<?= $category->id ?>" class="text-blue-600 hover:text-blue-800 font-medium underline">Edit</a>
                            <a href="?action=delete&id=<?= $category->id ?>"  onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800 font-medium underline">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?> 
                </tbody>
            </table>
        </div>

        <?php else: ?>
            <p class="text-center text-gray-600 mt-10 text-lg">No categories found.</p>
        <?php endif; ?>

    </div>
</section>

    </body>
</html>
