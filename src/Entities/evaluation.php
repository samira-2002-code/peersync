<?php

class Evaluation {

    private $note;

    public function __construct($note) {

        if ($note < 1 || $note > 5) {
            throw new Exception("La note doit être entre 1 et 5");
        }

        $this->note = $note;
    }

    public function getNote() {
        return $this->note;
    }
}