<?php

// En-têtes CORS pour autoriser les requêtes externes
header("Access-Control-Allow-Origin: http://localhost:8080");  // Remplacez par l'URL correcte de votre front-end
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=UTF-8");

require_once('pdo.php'); // Assurez-vous que votre connexion à la base de données est dans ce fichier

function login() {
    global $conn; // Assurez-vous que la variable $conn est accessible dans cette fonction

    // Vérification de la soumission du formulaire
    if (isset($_POST["username"]) && isset($_POST["password"])) {
        $login = $_POST["username"];
        $mdp = $_POST["password"];

        if ($login != "" && $mdp != "") {
            // Préparation de la requête SQL pour vérifier dans la table "Employe"
            $sql = "SELECT idEmploye, motDePasse, estGerant FROM Employe WHERE idEmploye = :login LIMIT 1";
            
            // Préparation de la requête
            $stmt = $conn->prepare($sql);
            $stmt->execute(array('login' => $login));

            // Vérification du résultat
            $user = $stmt->fetch();
            $stmt->closeCursor();  // Toujours fermer le curseur après l'exécution

            // Si un utilisateur est trouvé
            if ($user) {
                // Vérification du mot de passe
                if ($mdp == $user['motDePasse']) {
                    // Retourner une réponse JSON avec l'ID et le rôle de l'utilisateur (idEmploye et estGerant)
                    echo json_encode([
                        'success' => true,
                        'idEmploye' => $user['idEmploye'],
                        'estGerant' => $user['estGerant']
                    ]);
                    exit; // Arrêter l'exécution après avoir envoyé la réponse JSON
                } else {
                    echo json_encode(['success' => false, 'error' => 'Identifiant ou mot de passe incorrect']);
                    exit; // Arrêter l'exécution après avoir envoyé la réponse
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Identifiant ou mot de passe incorrect']);
                exit; // Arrêter l'exécution après avoir envoyé la réponse
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Identifiant ou mot de passe manquant']);
            exit; // Arrêter l'exécution après avoir envoyé la réponse
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Méthode incorrecte ou paramètres manquants']);
        exit; // Arrêter l'exécution après avoir envoyé la réponse
    }
}

// Appel de la fonction login
login();
?>
