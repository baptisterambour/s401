<?php
include 'pdo.php'; // Inclusion du fichier de connexion à la base de données

// Vérifier si l'ID du client est passé dans l'URL
if (isset($_GET['id'])) {
    $idClient = $_GET['id'];

    // Récupérer les données actuelles du client
    $sql = "SELECT * FROM Client WHERE idClient = :idClient";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':idClient', $idClient);
    $stmt->execute();
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérifier si les données du client existent
    if (!$client) {
        echo "Client non trouvé.";
        exit;
    }

    
    echo "<a href='voirClients.php'><button>Retour</button></a>";

    // Modifier le client si le formulaire est soumis
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $adresse = $_POST['adresse'];
        $mail = $_POST['mail'];
        $tel = $_POST['tel'];
        $dateNaissance = $_POST['dateNaissance'];

        // Requête de mise à jour
        $sql = "UPDATE Client 
                SET Nom = :nom, Prenom = :prenom, AdressePostale = :adresse, Mail = :mail, Tel = :tel, DateNaissance = :dateNaissance
                WHERE idClient = :idClient";
        
        $stmt = $pdo->prepare($sql);
        
        // Lier les paramètres
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':adresse', $adresse);
        $stmt->bindParam(':mail', $mail);
        $stmt->bindParam(':tel', $tel);
        $stmt->bindParam(':dateNaissance', $dateNaissance);
        $stmt->bindParam(':idClient', $idClient);

        // Exécuter la requête
        if ($stmt->execute()) {
            echo "Client modifié avec succès!";
        } else {
            echo "Erreur lors de la modification du client.";
        }
    }
} else {
    echo "Aucun client spécifié.";
    exit;
}
?>

<form method="POST">
    Nom: <input type="text" name="nom" value="<?= $client['Nom'] ?>" required><br>
    Prénom: <input type="text" name="prenom" value="<?= $client['Prenom'] ?>" required><br>
    Adresse: <input type="text" name="adresse" value="<?= $client['AdressePostale'] ?>" required><br>
    Mail: <input type="email" name="mail" value="<?= $client['Mail'] ?>" required><br>
    Tel: <input type="text" name="tel" value="<?= $client['Tel'] ?>" required><br>
    Date de naissance: <input type="date" name="dateNaissance" value="<?= $client['DateNaissance'] ?>" required><br>
    <button type="submit">Modifier Client</button>
</form>
