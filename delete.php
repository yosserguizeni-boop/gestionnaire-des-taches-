<?php
include '../db_connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = $conn->prepare("DELETE FROM taches WHERE id = ?");
    $stmt->bind_param("i", $id);  // i = integer
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header("Location: ../affichage.php?success=3");
exit;
?>