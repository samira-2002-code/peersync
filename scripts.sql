DROP DATABASE IF EXISTS peersunc;
CREATE DATABASE peersunc;
USE peersunc;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'tutor') NOT NULL
) ENGINE=InnoDB;
INSERT INTO users (nom,email,password,role)
VALUES ('Test','test@test.com','$2y$10$123456','student');

CREATE TABLE skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE user_skills (
    user_id INT,
    skill_id INT,
    niveau ENUM('maitrisee', 'a_travailler'),

    PRIMARY KEY (user_id, skill_id),

    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (skill_id) REFERENCES skills(id)
);
CREATE TABLE help_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100),
    description TEXT,
    technologie VARCHAR(100),
    statut VARCHAR(50) DEFAULT 'EN_ATTENTE',

    id_student INT NOT NULL,
    id_tutor INT NULL,

    FOREIGN KEY (id_student) REFERENCES users(id),
    FOREIGN KEY (id_tutor) REFERENCES users(id)
);