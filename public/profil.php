<?php
session_start();

// protection page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<div class="bg-indigo-600 text-white p-5 text-center text-2xl font-bold">
    Mon Profil 👤
</div>

<div class="flex justify-center mt-10">

    <div class="bg-white p-6 rounded-xl shadow-md w-96">

        <h2 class="text-xl font-bold mb-4">Informations utilisateur</h2>

        <p><b>ID :</b> <?= $_SESSION['user_id'] ?></p>
        <p><b>Nom :</b> <?= $_SESSION['user_name'] ?></p>
        <p><b>Role :</b> <?= $_SESSION['user_role'] ?></p>

        <a href="dashboard.php"
           class="block mt-5 text-center bg-blue-500 text-white p-2 rounded">
            Retour Dashboard
        </a>

        <a href="../scripts/logout.php"
           class="block mt-2 text-center bg-red-500 text-white p-2 rounded">
            Logout
        </a>

    </div>

</div>

</body>
</html>