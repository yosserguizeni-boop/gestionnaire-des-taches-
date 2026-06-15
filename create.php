<?php
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et nettoyer les données
    $titre        = trim($_POST['titre'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $statut       = $_POST['statut'] ?? 'en_attente';
    $priorite     = $_POST['priorite'] ?? 'moyenne';
    $date_ech     = $_POST['date_echeance'] ?? null;

    // Validation de base côté serveur
    if (empty($titre)) {
        header("Location: ../formulaire.php?error=titre_vide");
        exit;
    }

    // Requête préparée — OBLIGATOIRE pour éviter l'injection SQL
    $stmt = $conn->prepare(
        "INSERT INTO taches (titre, description, statut, priorite, date_echeance)
         VALUES (?, ?, ?, ?, ?)"
    );
    // s = string, s, s, s, s  (5 paramètres de type string)
    $stmt->bind_param("sssss", $titre, $description, $statut, $priorite, $date_ech);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: ../affichage.php?success=1");
    exit;
}
?>