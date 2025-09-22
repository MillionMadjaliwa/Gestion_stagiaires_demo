<?php
session_start();
require_once('connexiondb.php');

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('location:login.php');
    exit;
}

// Récupération des champs
$idS = isset($_POST['idS']) ? (int)$_POST['idS'] : 0;
$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$civilite = $_POST['civilite'] ?? '';
$idFiliere = isset($_POST['idFilie']) ? (int)$_POST['idFilie'] : 0;
$anciennePhoto = $_POST['anciennePhoto'] ?? '';

// Traitement de la photo
$photo = $_FILES['photo']['name'] ?? '';
$tmpPhoto = $_FILES['photo']['tmp_name'] ?? '';
$nomPhoto = $anciennePhoto; // Par défaut on garde l’ancienne

if (!empty($photo) && !empty($tmpPhoto)) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $extension = strtolower(pathinfo($photo, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions)) {
        die("Extension de fichier non autorisée.");
    }

    // Générer un nom unique pour éviter les conflits
    $nomPhoto = uniqid("stagiaire_", true) . '.' . $extension;
    $destination = "../images/" . $nomPhoto;

    // Déplacer la nouvelle photo
    if (move_uploaded_file($tmpPhoto, $destination)) {
        // Supprimer l’ancienne photo si ce n’est pas la photo par défaut
        if (!empty($anciennePhoto) && file_exists("../images/" . $anciennePhoto) && $anciennePhoto !== 'default.png') {
            unlink("../images/" . $anciennePhoto);
        }
    } else {
        die("Erreur lors du téléchargement de la photo.");
    }
}

try {
    // Vérification que la filière existe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM filiere WHERE idFiliere = ?");
    $stmt->execute([$idFiliere]);
    if ($stmt->fetchColumn() == 0) {
        die("Filière invalide.");
    }

    // Mise à jour
    $requete = "UPDATE stagiaire SET nom = ?, prenom = ?, civilite = ?, idFiliere = ?, photo = ? WHERE idStagiaire = ?";
    $params = [$nom, $prenom, $civilite, $idFiliere, $nomPhoto, $idS];

    $stmt = $pdo->prepare($requete);
    $stmt->execute($params);

    // Redirection
    header('location:stagiaire.php?modification=ok');
    exit;
} catch (PDOException $e) {
    echo "Erreur lors de la mise à jour : " . $e->getMessage();
}
?>
