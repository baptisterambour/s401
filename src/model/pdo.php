<?php
// Informations de connexion à la base de données
$host = "localhost";
$dbname = "lt305227_sae_test"; 
$username = "lt305227";
$password = "lt305227";

try {
    // Créer une nouvelle instance PDO pour la connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Définir le mode d'erreur sur Exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Afficher un message d'erreur si la connexion échoue
    die("Erreur : " . $e->getMessage());
}
?>
