<?php

require_once __DIR__ . "/../src/Repositories/HelpRequestRepository.php";

try {

    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $technologie = $_POST['technologie'];
    $id_student = $_POST['id_student'];

  
    $repo = new HelpRequestRepository();

    $repo->create(
        $titre,
        $description,
        $technologie,
        $id_student
    );

    header("Location: ../public/dashboard.php");
    exit;

} catch (Exception $e) {

    echo "Erreur: " . $e->getMessage();
}