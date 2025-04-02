<?php

// En-têtes CORS pour autoriser les requêtes externes
header("Access-Control-Allow-Origin: http://localhost:8080"); // Remplacez par votre domaine ou laissez '*' si public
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
    
    // Ne pas afficher les données ici, juste établir la connexion
    // Supprimer ou commenter ces lignes:
    // $stmt = $conn->query("SELECT idEmploye, motDePasse, estGerant FROM Employe");
    // $data = $stmt->fetchAll();
    // echo json_encode($data);

} catch (PDOException $e) {
    echo json_encode(["error" => "Connexion échouée: " . $e->getMessage()]);
    exit; // Arrêter l'exécution en cas d'erreur
}
?>
