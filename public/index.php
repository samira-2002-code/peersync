<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>PeerSync Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-md w-96">

    <h1 class="text-2xl font-bold text-center mb-6">
        PeerSync Login
    </h1>

    <form method="POST" action="../scripts/login_process.php" class="space-y-4">

        <input type="email" name="email" placeholder="Email"
            class="w-full p-2 border rounded">

        <input type="password" name="password" placeholder="Password"
            class="w-full p-2 border rounded">

        <button class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
            Login
        </button>

    </form>

</div>

</body>
</html>