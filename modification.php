<?php

require_once 'config/connexion.php';

/* Vérifier que l'id est présent */
if (!isset($_GET['id'])) {
    die("Étudiant introuvable.");
}

$id = $_GET['id'];

/* Récupérer l'étudiant */
$requete = $db->prepare(
    "SELECT * FROM etudiant WHERE id = ?"
);

$requete->execute([$id]);

$etudiant = $requete->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Étudiant inexistant.");
}

/* Mise à jour */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $update = $db->prepare(
        "UPDATE etudiant
         SET nom = ?,
             prenom = ?,
             telephone = ?,
             date_naissance = ?,
             commentaire = ?
         WHERE id = ?"
    );

    $update->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['telephone'],
        $_POST['date_naissance'],
        $_POST['commentaire'],
        $id
    ]);

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<section id="div">

<h1>Modifier un étudiant</h1>

<form id="student-form" method="POST" novalidate>

    <div id="div1">
        <div class="field-group">
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= htmlspecialchars($etudiant['nom']) ?>"
                placeholder="Nom"
                required
            >
            <div class="error-message" id="error-nom"></div>
        </div>

        <div class="field-group">
            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= htmlspecialchars($etudiant['prenom']) ?>"
                placeholder="Prénom"
                required
            >
            <div class="error-message" id="error-prenom"></div>
        </div>
    </div>

    <div id="div2">
        <div class="field-group">
            <input
                type="tel"
                id="telephone"
                name="telephone"
                value="<?= htmlspecialchars($etudiant['telephone']) ?>"
                pattern="[0-9]{10}"
                placeholder="0155467890"
                required
            >
            <div class="error-message" id="error-telephone"></div>
        </div>

        <div class="field-group">
            <input
                type="date"
                id="date_naissance"
                name="date_naissance"
                value="<?= $etudiant['date_naissance'] ?>"
                required
            >
            <div class="error-message" id="error-date_naissance"></div>
        </div>
    </div>

    <textarea
        id="commentaire"
        name="commentaire"
        rows="5"
        cols="44"
        style="resize:none;"
        placeholder="Dire quelque chose"><?= htmlspecialchars($etudiant['commentaire']) ?></textarea>
    <div class="error-message" id="error-commentaire"></div>

    <br>

    <input type="submit" value="Mettre à jour">

</form>

</section>

<hr>

<div style="text-align:center; margin-top: 20px;">
    <a href="index.php">Retour à la liste</a>
</div>

<script src="assets/script.js"></script>

</body>
</html>