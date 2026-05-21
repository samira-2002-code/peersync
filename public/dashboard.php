<?php

require_once __DIR__ . "/../config/Database.php";

$db = (new Database())->connect();

$sql = "SELECT * FROM help_requests";
$stmt = $db->prepare($sql);
$stmt->execute();

$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<div class="bg-blue-600 text-white p-4 text-center text-2xl font-bold">
    PeerSync Dashboard 🚀
</div>

<div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

<?php foreach ($tickets as $t): ?>

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-xl transition">

        <h2 class="text-xl font-bold text-gray-800">
            <?= $t['titre'] ?>
        </h2>

        <p class="text-gray-600 mt-2">
            <?= $t['description'] ?>
        </p>

        <p class="mt-2 text-sm text-gray-500">
            💻 <?= $t['technologie'] ?>
        </p>

        <!-- STATUS -->
        <div class="mt-3">
            <span class="px-3 py-1 text-sm rounded-full
                <?php
                    if ($t['statut'] == 'EN_ATTENTE') echo 'bg-yellow-200 text-yellow-800';
                    if ($t['statut'] == 'ASSIGNE') echo 'bg-blue-200 text-blue-800';
                    if ($t['statut'] == 'RESOLUE') echo 'bg-green-200 text-green-800';
                ?>">
                <?= $t['statut'] ?>
            </span>
        </div>

        <!-- ACTIONS -->
        <div class="mt-4 flex gap-2">

            <!-- ASSIGN -->
            <form action="../scripts/assign_process.php" method="POST">
                <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">
                <input type="hidden" name="tutor_id" value="2">

                <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                    Prendre
                </button>
            </form>

            <!-- RESOLVE -->
            <form action="../scripts/close_process.php" method="POST">
                <input type="hidden" name="ticket_id" value="<?= $t['id'] ?>">

                <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                    Résolu
                </button>
            </form>

        </div>

    </div>

<?php endforeach; ?>

</div>

</body>
</html>