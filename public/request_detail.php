<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un ticket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-lg">

        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
            Créer une demande d'aide
        </h2>

        <form action="../scripts/request_process.php" method="POST" class="space-y-4">

            <div>
                <label class="block text-gray-700 font-medium">Titre</label>
                <input type="text" name="titre" required
                    class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Description</label>
                <textarea name="description" required rows="4"
                    class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Technologie</label>
                <input type="text" name="technologie"
                    class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

           
            <input type="hidden" name="id_student" value="1">

            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 rounded-lg transition">
                Envoyer 
            </button>

        </form>
    </div>

</body>
</html>