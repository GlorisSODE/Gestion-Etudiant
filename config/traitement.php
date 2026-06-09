<?php
require_once __DIR__ . '/connexion.php';
// Vérifier que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $requete = $db->prepare("
        INSERT INTO etudiant
        (nom, prenom, telephone, date_naissance, commentaire)
        VALUES
        (?, ?, ?, ?, ?)
    ");

    $requete->execute([
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['telephone'],
        $_POST['date_naissance'],
        $_POST['commentaire']
    ]);

    header('Location: ../index.php');
    exit;
}
?>