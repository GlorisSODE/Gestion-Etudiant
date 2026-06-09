<?php
require_once 'config/connexion.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

$requete = $db->prepare(
    "DELETE FROM etudiant WHERE id = ?"
);
$requete->execute([$id]);

header('Location: index.php');
exit;
?>
