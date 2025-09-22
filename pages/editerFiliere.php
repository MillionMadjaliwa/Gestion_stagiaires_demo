<?php
session_start();
require_once("connexiondb.php");

try {
    if (isset($_SESSION['user'])) {
        $idfil = isset($_GET['idF']) ? (int)$_GET['idF'] : 0;
        $requet = "SELECT * FROM filiere WHERE idFiliere = ?";
        $stmt = $pdo->prepare($requet);
        $stmt->execute([$idfil]);
        $filiere = $stmt->fetch();

        if (!$filiere) {
            die("Filière introuvable.");
        }

        $nomf = htmlspecialchars($filiere['nomFiliere']);
        $niveauf = strtolower($filiere['niveau']);
    } else {
        header('location:login.php');
        exit;
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Édition d'une filière</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/monstyle.css">
</head>

<body>
    <?php include("menu.php"); ?>

    <div class="container">
        <div class="panel panel-primary marginTop">
            <div class="panel-heading">Édition de la filière</div>
            <div class="panel-body">
                <form action="updateFiliere.php" method="post" class="form">
                    <input type="hidden" name="idF" value="<?php echo $idfil; ?>">

                    <div class="form-group">
                        <label for="nomF">Nom de la filière :</label>
                        <input type="text" id="nomF" name="nomF" class="form-control"
                               placeholder="Nom de la filière"
                               value="<?php echo $nomf; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="niveau">Niveau :</label>
                        <select class="form-control" id="niveau" name="valeurNiveauUser" required>
                            <option value="">-- Choisir un niveau --</option>
                            <option value="Technicien" <?php if ($niveauf === "t") echo "selected"; ?>>Technicien</option>
                            <option value="Licence" <?php if ($niveauf === "l") echo "selected"; ?>>Licence</option>
                            <option value="Master" <?php if ($niveauf === "m") echo "selected"; ?>>Master</option>
                            <option value="Qualifié" <?php if ($niveauf === "q") echo "selected"; ?>>Qualifié</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <span class="glyphicon glyphicon-save"></span> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</body
</html>