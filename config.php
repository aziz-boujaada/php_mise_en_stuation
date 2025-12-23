<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'shop_db';

// Connexion MySQLi (Orienté Objet)
$conn = new mysqli($host, $username, $password, $database);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}