<?php
require_once 'config/connexion.php';
// Vérifier que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $requete = $db->prepare("
        INSERT INTO etudiants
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

    header('Location: index.php');
    exit;
}
?>