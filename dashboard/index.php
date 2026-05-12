<?php
session_start();

include 'includes/db.php';     
include 'includes/header.php';


if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}


if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}



$donations = $db->run("SELECT MONTH(created_at) as month, COUNT(*) as total FROM donations GROUP BY MONTH(created_at)")->fetchAll(PDO::FETCH_ASSOC);

$requests = $db->run("SELECT MONTH(created_at) as month, COUNT(*) as total FROM requests GROUP BY MONTH(created_at)")->fetchAll(PDO::FETCH_ASSOC);



$donations_js = array_fill(1, 12, 0);
foreach ($donations as $d) {
    $donations_js[$d['month']] = $d['total'];
}

$requests_js = array_fill(1, 12, 0);
foreach ($requests as $r) {
    $requests_js[$r['month']] = $r['total'];
}

?>

<main>
    <div class="container mx-auto my-12">

        <div class="w-full mb-12 flex gap-4">

            <div class="w-1/3 border border-gray-300 p-8 rounded-md space-y-4">
                <h2 class="text-2xl font-bold">Categories</h2>
                <p>Rows: <?= $db->count("SELECT id FROM categories"); ?></p>
                <a href="categories/index.php" class="underline text-blue-800">Manage</a>
            </div>

            <div class="w-1/3 border border-gray-300 p-8 rounded-md space-y-4">
                <h2 class="text-2xl font-bold">Requests</h2>
                <p>Rows: <?= $db->count("SELECT id FROM requests"); ?></p>
                <a href="requests/index.php" class="underline text-blue-800">Manage</a>
            </div>

            <div class="w-1/3 border border-gray-300 p-8 rounded-md space-y-4">
                <h2 class="text-2xl font-bold">Donations</h2>
                <p>Rows: <?= $db->count("SELECT id FROM donations"); ?></p>
                <a href="donations/index.php" class="underline text-blue-800">Manage</a>
            </div>

        </div>

        <div class="w-full">
            <canvas class="w-full h-64" id="chart_div"></canvas>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const chart_div = document.getElementById('chart_div');

    
    const donations = <?= json_encode(array_values($donations_js)) ?>;
    const requests  = <?= json_encode(array_values($requests_js)) ?>;


    const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    new Chart(chart_div, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Blood Donations',
                    data: donations,
                    borderColor: '#dc2626', 
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false
                },
                {
                    label: 'Blood Requests',
                    data: requests,
                    borderColor: '#2563eb', 
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: 20,   
                    ticks: {
                        stepSize: 5
                    }
                }
            }
        }
    });
</script>

</body>
</html>
