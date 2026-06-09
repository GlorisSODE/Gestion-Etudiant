<?php
$db = new PDO(
    'mysql:host=localhost;dbname=gestion_db',
    'root',
    ''
);

// Récupération des étudiants
$etudiants = $db->query("SELECT * FROM etudiants ORDER BY id DESC");
?>

<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<section id="div">

```
<h1>Formulaire</h1>

<form action="traitement.php" method="POST">

    <div id="div1">
        <input type="text"
               name="nom"
               placeholder="Nom"
               required>

        <input type="text"
               name="prenom"
               placeholder="Prénom"
               required>
    </div>

    <div id="div2">
        <input type="tel"
               name="telephone"
               pattern="[0-9]{10}"
               placeholder="0155467890"
               required>

        <input type="date"
               name="date_naissance"
               required>
    </div>

<textarea
    name="commentaire"
    rows="5"
    cols="44"
    style="resize:none;"
    placeholder="Dire quelque chose">
</textarea>

    <br>

    <input type="submit"
           name="btn"
           value="Envoyer">

</form>
```

</section>

<hr>

<h2>Liste des étudiants</h2>

<table border="1" cellpadding="10">

```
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

            <a href="modifier.php?id=<?= $etudiant['id']; ?>">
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
```

</table>

</body>
</html>
