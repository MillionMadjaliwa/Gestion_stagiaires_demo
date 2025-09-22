<?php
session_start();
require_once('connexiondb.php');

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

// Récupérer les données et sécuriser
$nom = isset($_POST['nom']) ? trim($_POST['nom']) : "";
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : "";
$civilite = isset($_POST['civilite']) ? trim($_POST['civilite']) : "";
$idFilie = isset($_POST['idFilie']) ? intval($_POST['idFilie']) : 0;

// Vérification si la filière existe
$checkFiliere = $pdo->prepare("SELECT COUNT(*) FROM filiere WHERE idFiliere = ?");
$checkFiliere->execute([$idFilie]);
if ($checkFiliere->fetchColumn() == 0) {
    echo "Erreur : La filière sélectionnée n'existe pas.";
    exit();
}

// Traitement de la photo
$nomPhoto = "";
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['photo']['tmp_name'];
    $fileName = basename($_FILES['photo']['name']);
    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($extension, $extensionsAutorisees)) {
        $nomPhoto = uniqid('photo_', true) . '.' . $extension;
        move_uploaded_file($tmpName, "../images/" . $nomPhoto);
    } else {
        echo "Erreur : Format de fichier non autorisé.";
        exit();
    }
}

// Insertion des données
try {
    $sql = "INSERT INTO stagiaire (nom, prenom, civilite, photo, idFiliere) 
            VALUES (:nom, :prenom, :civilite, :photo, :idFiliere)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':civilite' => $civilite,
        ':photo' => $nomPhoto,
        ':idFiliere' => $idFilie
    ]);

    // Redirection après succès
    header('Location: stagiaire.php');
    exit();

} catch (PDOException $e) {
    echo "Erreur d'insertion : " . $e->getMessage();
    exit();
}
?>
