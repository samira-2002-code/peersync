-- Active: 1777541647777@@127.0.0.1@3306@peersunc
CREATE DATABASE peersunc;
use peersunc;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'tutor') NOT NULL
);
CREATE TABLE skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100)
);

CREATE TABLE help_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(100),
    description TEXT,
    technologie VARCHAR(100),
    statut VARCHAR(50)
);

