<?php
include '../db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = (int)($_POST['id'] ?? 0);
    $titre        = trim($_POST['titre'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $statut       = $_POST['statut'] ?? 'en_attente';
    $priorite     = $_POST['priorite'] ?? 'moyenne';
    $date_ech     = $_POST['date_echeance'] ?? null;

    if ($id === 0 || empty($titre)) {
        header("Location: ../affichage.php?error=1");
        exit;
    }

    $stmt = $conn->prepare(
        "UPDATE taches SET titre=?, description=?, statut=?, priorite=?, date_echeance=?
         WHERE id=?"
    );
    // 5 strings + 1 integer
    $stmt->bind_param("sssssi", $titre, $description, $statut, $priorite, $date_ech, $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: ../affichage.php?success=2");
    exit;
}
?>