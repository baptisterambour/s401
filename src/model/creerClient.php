<?php
include 'pdo.php';  // Inclusion du fichier de connexion à la base de données
echo "<a href='voirClients.php'><button>Retour</button></a>";
// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    


    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $mail = $_POST['mail'];
    $tel = $_POST['tel'];
    $dateNaissance = $_POST['dateNaissance'];

    // Préparer la requête d'insertion
    $sql = "INSERT INTO Client (Nom, Prenom, AdressePostale, Mail, Tel, DateNaissance) 
            VALUES (:nom, :prenom, :adresse, :mail, :tel, :dateNaissance)";
    
    $stmt = $pdo->prepare($sql);
    
    // Lier les paramètres
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':adresse', $adresse);
    $stmt->bindParam(':mail', $mail);
    $stmt->bindParam(':tel', $tel);
    $stmt->bindParam(':dateNaissance', $dateNaissance);

    // Exécuter la requête
    if ($stmt->execute()) {
        echo "Client ajouté avec succès!";
    } else {
        echo "Erreur lors de l'ajout du client.";
    }
}
?>

<form method="POST">
    Nom: <input type="text" name="nom" required><br>
    Prénom: <input type="text" name="prenom" required><br>
    Adresse: <input type="text" name="adresse" required><br>
    Mail: <input type="email" name="mail" required><br>
    Tel: <input type="text" name="tel" required><br>
    Date de naissance: <input type="date" name="dateNaissance" required><br>
    <button type="submit">Ajouter Client</button>
</form>
