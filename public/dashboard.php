<?php

require_once __DIR__ . "/../config/Database.php";

$db = (new Database())->connect();

$sql = "SELECT * FROM help_requests ORDER BY id DESC";
$stmt = $db->prepare($sql);
$stmt->execute();

$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// split recent / old
$recent = array_slice($tickets, 0, 3);
$others = array_slice($tickets, 3);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>PeerSync Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-6 text-center text-3xl font-bold shadow-lg">
    🚀 PeerSync Dashboard
</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-6">

    <div class="bg-white rounded-xl shadow p-5 text-center">
        <h2 class="text-gray-500">Total Requests</h2>
        <p class="text-2xl font-bold"><?= count($tickets) ?></p>
    </div>

    <div class="bg-yellow-100 rounded-xl shadow p-5 text-center">
        <h2 class="text-yellow-700">En attente</h2>
        <p class="text-2xl font-bold">
            <?= count(array_filter($tickets, fn($t) => $t['statut'] == 'EN_ATTENTE')) ?>
        </p>
    </div>

    <div class="bg-green-100 rounded-xl shadow p-5 text-center">
        <h2 class="text-green-700">Résolues</h2>
        <p class="text-2xl font-bold">
            <?= count(array_filter($tickets, fn($t) => $t['statut'] == 'RESOLUE')) ?>
        </p>
    </div>

</div>

<!-- RECENT REQUESTS -->
<div class="px-6">
    <h2 class="text-xl font-bold mb-3">🔥 Recent Requests</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <?php foreach ($recent as $t): ?>
        <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-blue-500">

            <h3 class="font-bold text-lg"><?= $t['titre'] ?></h3>

            <p class="text-gray-600 text-sm mt-1">
                <?= $t['description'] ?>
            </p>

            <p class="text-xs mt-2 text-gray-500">
                💻 <?= $t['technologie'] ?>
            </p>

            <span class="inline-block mt-3 px-2 py-1 text-xs rounded-full
                <?php
                    if ($t['statut'] == 'EN_ATTENTE') echo 'bg-yellow-200 text-yellow-800';
                    if ($t['statut'] == 'ASSIGNE') echo 'bg-blue-200 text-blue-800';
                    if ($t['statut'] == 'RESOLUE') echo 'bg-green-200 text-green-800';
                ?>">
                <?= $t['statut'] ?>
            </span>

        </div>
        <?php endforeach; ?>

    </div>
</div>

<!-- ALL REQUESTS -->
<div class="p-6 mt-6">
    <h2 class="text-xl font-bold mb-3">📋 All Requests</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php foreach ($others as $t): ?>
        <div class="bg-white rounded-xl shadow-md p-5 hover:shadow-xl transition">

            <h2 class="text-xl font-bold"><?= $t['titre'] ?></h2>

            <p class="text-gray-600 mt-2"><?= $t['description'] ?></p>

            <p class="text-sm text-gray-500 mt-2">
                💻 <?= $t['technologie'] ?>
            </p>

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

        </div>
        <?php endforeach; ?>

    </div>
</div>

</body>
</html>