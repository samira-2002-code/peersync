<?php

require_once __DIR__ . "/../../config/Database.php";

class HelpRequestRepository {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function create($titre, $description, $tech, $student_id) {

        $sql = "INSERT INTO help_requests
                (titre, description, technologie, statut, id_student)
                VALUES (:t, :d, :tech, 'EN_ATTENTE', :s)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":t" => $titre,
            ":d" => $description,
            ":tech" => $tech,
            ":s" => $student_id
        ]);
    }

 
    public function getAll() {

        $sql = "SELECT * FROM help_requests";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function assign($ticket_id, $tutor_id) {

        $sql = "UPDATE help_requests
                SET id_tutor = :tutor,
                    statut = 'ASSIGNE'
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":tutor" => $tutor_id,
            ":id" => $ticket_id
        ]);
    }

    
    public function resolve($ticket_id) {

        $sql = "UPDATE help_requests
                SET statut = 'RESOLUE'
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":id" => $ticket_id
        ]);
    }
}