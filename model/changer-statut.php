<?php
require_once '../bdd/connexion.php';

if (isset($_GET['id']) && isset($_GET['statut'])) {
    $id = intval($_GET['id']);
    $statutActuel = $_GET['statut'];

    // Basculer le statut
    $nouveauStatut = ($statutActuel === 'payé') ? 'non payé' : 'payé';

    $stmt = $pdo->prepare("UPDATE salaire SET statut = ? WHERE id = ?");
    $stmt->execute([$nouveauStatut, $id]);

    // Rediriger vers la page précédente
    header("Location:../view/salaire"); // ajuste le lien selon ton projet
    exit();
}
