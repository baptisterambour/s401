<?php
// Inclure la connexion à la base de données
require_once('pdo.php');

// Vérification de la soumission du formulaire
if (isset($_POST["username"]) && isset($_POST["password"])) {
    $login = $_POST["username"];  // Identifiant (id)
    $mdp = $_POST["password"];    // Mot de passe

    if ($login != "" && $mdp != "") {
        // Préparation de la requête SQL pour vérifier dans la table "employe"
        $sql = "SELECT count(*) AS Nbrows FROM employe WHERE id = :login AND mot_de_passe = :mdp;";
        
        // Préparation de la requête
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array('login' => $login, 'mdp' => $mdp));

        // Récupération du nombre d'enregistrements
        $rows = $stmt->fetch();
        $stmt->closeCursor();

        // Si l'utilisateur est trouvé
        if ($rows['Nbrows'] > 0) {
            // Connexion réussie, redirection vers google.fr, REDIRECTION A MODIFIER A L AVENIR
            header('Location: https://www.google.fr');
            exit();  // Ne pas oublier de quitter l'exécution du script
        } else {
            // Si les identifiants sont incorrects, rediriger vers le formulaire avec une erreur
            header('Location: /index.html?error=true');
            exit();
        }
    }
}
?>
