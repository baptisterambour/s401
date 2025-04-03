<?php
include 'pdo.php'; // Inclusion du fichier de connexion à la base de données

// Vérifier si l'ID du client est passé dans l'URL
if (isset($_GET['id'])) {
    $idClient = $_GET['id'];

    echo "<a href='voirClients.php'><button>Retour</button></a>";


    // Vérifier si le client a déjà une carte membre
    $sql = "SELECT COUNT(*) FROM CarteMembres WHERE idClient = :idClient";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':idClient', $idClient);
    $stmt->execute();
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        // Si le client a déjà une carte membre, afficher un message
        echo "Le client a déjà une carte membre.";
    } else {
        // Si le client n'a pas de carte membre, l'attribuer
        $sql = "INSERT INTO CarteMembres (idClient) VALUES (:idClient)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':idClient', $idClient);

        if ($stmt->execute()) {
            echo "Carte membre attribuée avec succès au client!";
        } else {
            echo "Erreur lors de l'attribution de la carte membre.";
        }
    }
} else {
    echo "Aucun client spécifié.";
}
?>
