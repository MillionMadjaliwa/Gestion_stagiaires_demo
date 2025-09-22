<?php
session_start();
require_once("connexiondb.php");

try {
    if (!isset($_SESSION['user'])) {
        header('location:login.php');
        exit;
    }

    $idS = isset($_GET['idS']) ? (int)$_GET['idS'] : 0;
    $stmt = $pdo->prepare("SELECT * FROM stagiaire WHERE idStagiaire = ?");
    $stmt->execute([$idS]);
    $stagiaire = $stmt->fetch();

    if (!$stagiaire) {
        die("Stagiaire introuvable.");
    }

    $nom = $stagiaire['nom'];
    $prenom = $stagiaire['prenom'];
    $civilite = strtoupper($stagiaire['civilite']);
    $idFiliere = $stagiaire['idFiliere'];
    $nomPhoto = $stagiaire['photo'];

    $resulatF = $pdo->query("SELECT * FROM filiere");
} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Édition de Stagiaire</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/monstyle.css">
</head>
<body>
<?php include("menu.php"); ?>

<div class="container">
    <div class="panel panel-primary marginTop">
        <div class="panel-heading">Édition de Stagiaire :</div>
        <div class="panel-body">
            <form action="updateStagiaire.php" method="post" class="form" enctype="multipart/form-data">
                <input type="hidden" name="idS" value="<?= $idS ?>">
                <input type="hidden" name="anciennePhoto" value="<?= htmlspecialchars($nomPhoto) ?>">

                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input id="nom" type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input id="prenom" type="text" name="prenom" value="<?= htmlspecialchars($prenom) ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Civilité :</label><br>
                    <label><input type="radio" name="civilite" value="M" <?= $civilite === 'M' ? 'checked' : '' ?>> M</label><br>
                    <label><input type="radio" name="civilite" value="F" <?= $civilite === 'F' ? 'checked' : '' ?>> F</label>
                </div>

                <div class="form-group">
                    <label for="filiere">Filière :</label>
                    <select name="idFilie" id="filiere" class="form-control" required>
                        <option value="">-- Choisissez une filière --</option>
                        <?php while ($filiere = $resulatF->fetch()): ?>
                            <option value="<?= $filiere['idFiliere'] ?>" <?= $filiere['idFiliere'] == $idFiliere ? 'selected' : '' ?>>
                                <?= htmlspecialchars($filiere['nomFiliere']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Photo actuelle :</label><br>
                    <img src="../images/<?= htmlspecialchars($nomPhoto ?: 'default.png') ?>" width="120" alt="Photo du stagiaire">
                </div>

                <div class="form-group">
                    <label for="photo">Changer la photo :</label>
                    <input id="photo" type="file" name="photo" accept="image/*" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    <span class="glyphicon glyphicon-save"></span> Enregistrer
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
