<?php

require_once __DIR__ . "/../src/Repositories/HelpRequestRepository.php";
require_once __DIR__ . "/../src/Entities/HelpRequest.php";

try {

    $ticket_id = $_POST['ticket_id'];
    $tutor_id = $_POST['tutor_id'];

   
    $ticket = new HelpRequest(
        "tmp",
        "tmp",
        "tmp",
        1
    );


    $ticket->assignTo($tutor_id);

    
    $repo = new HelpRequestRepository();

    $repo->assign($ticket_id, $tutor_id);

    header("Location: ../public/dashboard.php");
    exit;

} catch (Exception $e) {

    echo "Erreur: " . $e->getMessage();
}