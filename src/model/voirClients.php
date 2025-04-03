<?php
include 'pdo.php'; // Inclusion du fichier de connexion à la base de données

// Récupérer tous les clients
$sql = "SELECT * FROM Client";
$stmt = $pdo->query($sql);
echo "<a href='creerClient.php'><button>Nouveau client</button></a>";

echo "<table border='1'>
        <tr>
            <th>ID Client</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Adresse</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Date de Naissance</th>
            <th>Actions</th>
        </tr>";

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <td>{$row['idClient']}</td>
            <td>{$row['Nom']}</td>
            <td>{$row['Prenom']}</td>
            <td>{$row['AdressePostale']}</td>
            <td>{$row['Mail']}</td>
            <td>{$row['Tel']}</td>
            <td>{$row['DateNaissance']}</td>
            <td>
                <a href='modifierClient.php?id={$row['idClient']}'>Modifier</a>
                <a href='attribuerCarte.php?id={$row['idClient']}'>Attribuer Carte</a>
            </td>
        </tr>";
}

echo "</table>";

?>
