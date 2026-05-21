<?php

require_once __DIR__ . "/../Enums/Status.php";

class HelpRequest {

    private $id;
    private $titre;
    private $description;
    private $technologie;
    private $status;
    private $id_student;
    private $id_tutor;

    public function __construct($titre, $description, $technologie, $id_student) {
        $this->titre = $titre;
        $this->description = $description;
        $this->technologie = $technologie;
        $this->id_student = $id_student;

        $this->status = Status::EN_ATTENTE;
    }

    public function assignTo($tutor_id) {

        if ($tutor_id == $this->id_student) {
            throw new Exception("Un étudiant ne peut pas s’assigner son propre ticket");
        }

        $this->id_tutor = $tutor_id;
        $this->status = Status::ASSIGNE;
    }

    public function resolve() {
        $this->status = Status::RESOLUE;
    }

    public function getStatus() {
        return $this->status;
    }
}
?>



