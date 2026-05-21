<?php

require_once __DIR__ ."/../../config/Database.php";
require_once __DIR__ ."/../../src/Entities/User.php";
class userRepository{
    private $db;
    public function __construct(){
     $this->db =(new Database())->connect();
    }

   
}




?>