<?php
session_start();
require_once('connexiondb.php');

try {
    // Vérifier que l'utilisateur est connecté
    if (!isset($_SESSION['user'])) {
        header('location:login.php');
        exit;
    }

    // Récupération et nettoyage des champs
    $idf = isset($_POST['idF']) ? (int)$_POST['idF'] : 0;
    $nomf = isset($_POST['nomF']) ? trim($_POST['nomF']) : "";
    $niveauf = isset($_POST['valeurNiveauUser']) ? trim($_POST['valeurNiveauUser']) : "";

    // Vérification basique
    if ($idf === 0 || $nomf === "" || $niveauf === "") {
        die("Tous les champs sont obligatoires.");
    }

    // Mise à jour
    $requete = "UPDATE filiere SET nomFiliere = ?, niveau = ? WHERE idFiliere = ?";
    $parametres = array($nomf, $niveauf, $idf);

    $resultat = $pdo->prepare($requete);
    $resultat->execute($parametres);

    // Redirection après succès
    header('location:filiere.php?modification=ok');
    exit;

} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
