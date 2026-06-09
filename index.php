<?php
require_once 'config/connexion.php';
// Récupération des étudiants
$etudiants = $db->query("SELECT * FROM etudiant ORDER BY id DESC");
?>
<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<section id="div">

<h1>Formulaire</h1>

<form id="student-form" action="config/traitement.php" method="POST" novalidate>

    <div id="div1">
        <div class="field-group">
            <input type="text"
                   id="nom"
                   name="nom"
                   placeholder="Nom"
                   required>
            <div class="error-message" id="error-nom"></div>
        </div>

        <div class="field-group">
            <input type="text"
                   id="prenom"
                   name="prenom"
                   placeholder="Prénom"
                   required>
            <div class="error-message" id="error-prenom"></div>
        </div>
    </div>

    <div id="div2">
        <div class="field-group">
            <input type="tel"
                   id="telephone"
                   name="telephone"
                   pattern="[0-9]{10}"
                   placeholder="0155467890"
                   required>
            <div class="error-message" id="error-telephone"></div>
        </div>

        <div class="field-group">
            <input type="date"
                   id="date_naissance"
                   name="date_naissance"
                   required>
            <div class="error-message" id="error-date_naissance"></div>
        </div>
    </div>

<textarea
    id="commentaire"
    name="commentaire"
    rows="5"
    cols="44"
    style="resize:none;"
    placeholder="Dire quelque chose"></textarea>
<div class="error-message" id="error-commentaire"></div>

    <br>

    <input type="submit"
           name="btn"
           value="Envoyer">

</form>

</section>

<hr>

<h2>Liste des étudiants</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Téléphone</th>
    <th>Date de naissance</th>
    <th>Commentaire</th>
    <th>Actions</th>
</tr>

<?php while($etudiant = $etudiants->fetch(PDO::FETCH_ASSOC)) : ?>

    <tr>

        <td><?= $etudiant['id']; ?></td>

        <td><?= htmlspecialchars($etudiant['nom']); ?></td>

        <td><?= htmlspecialchars($etudiant['prenom']); ?></td>

        <td><?= htmlspecialchars($etudiant['telephone']); ?></td>

        <td><?= htmlspecialchars($etudiant['date_naissance']); ?></td>

        <td><?= htmlspecialchars($etudiant['commentaire']); ?></td>

        <td>

            <a href="modification.php?id=<?= $etudiant['id']; ?>">
                Modifier
            </a>

            |

            <a href="supprimer.php?id=<?= $etudiant['id']; ?>"
               onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                Supprimer
            </a>

        </td>

    </tr>

<?php endwhile; ?>

</table>

<script src="assets/script.js"></script>
</body>
</html>
