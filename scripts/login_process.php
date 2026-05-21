<?php

session_start();

require_once __DIR__ . "/../config/Database.php";

try {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $db = (new Database())->connect();

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ":email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        throw new Exception("Utilisateur introuvable");
    }

    if (!password_verify($password, $user['password'])) {
        throw new Exception("Mot de passe incorrect");
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['nom'];
    $_SESSION['user_role'] = $user['role'];

    header("Location: ../public/dashboard.php");
    exit;

} catch (Exception $e) {

    echo "Erreur login : " . $e->getMessage();
}