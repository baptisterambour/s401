<?php

// En-têtes CORS pour autoriser les requêtes externes
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); // Méthodes autorisées
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Entêtes autorisées
header("Access-Control-Allow-Credentials: true"); // Pour autoriser les cookies si besoin
header("Content-Type: application/json; charset=UTF-8"); // Type de contenu JSON

$host = "localhost"; // Remplacez par l'hôte de ta BDD
$user = "pk203743"; // Ton utilisateur MySQL
$pass = "pk203743"; // Ton mot de passe MySQL
$dbname = "pk203743_S401"; // Nom de la BDD

// Connexion à la base de données avec PDO
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

} catch (PDOException $e) {
    echo json_encode(["error" => "Connexion échouée: " . $e->getMessage()]);
    exit;
}
?>
