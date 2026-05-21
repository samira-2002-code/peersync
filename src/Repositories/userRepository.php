<?php

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../src/Entities/User.php";

class UserRepository {

    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function createUser($nom, $email, $password, $role) {
        $sql = "INSERT INTO users(nom, email, password, role)
                VALUES (:nom, :email, :password, :role)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":nom" => $nom,
            ":email" => $email,
            ":password" => password_hash($password, PASSWORD_DEFAULT),
            ":role" => $role
        ]);
    }

    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return new User(
                $data['id'],
                $data['nom'],
                $data['email'],
                $data['role']
            );
        }

        return null;
    }

    public function addSkillToUser($user_id, $skill_id, $niveau) {
        $sql = "INSERT INTO user_skills (user_id, skill_id, niveau)
                VALUES (:user_id, :skill_id, :niveau)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":user_id" => $user_id,
            ":skill_id" => $skill_id,
            ":niveau" => $niveau
        ]);
    }

    public function getUserSkills($user_id) {
        $sql = "SELECT s.nom, us.niveau
                FROM user_skills us
                JOIN skills s ON us.skill_id = s.id
                WHERE us.user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":user_id" => $user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>