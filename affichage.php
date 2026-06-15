<?php
include 'db_connect.php';
include 'includes/header.php';

// Récupérer le filtre de recherche (depuis le champ de recherche JS)
$filtre = isset($_GET['search']) ? trim($_GET['search']) : '';

// Requête préparée avec recherche optionnelle
if ($filtre !== '') {
    $stmt = $conn->prepare(
        "SELECT * FROM taches WHERE titre LIKE ? OR description LIKE ? ORDER BY date_creation DESC"
    );
    $like = "%$filtre%";
    $stmt->bind_param("ss", $like, $like);
} else {
    $stmt = $conn->prepare("SELECT * FROM taches ORDER BY date_creation DESC");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<main>
    <div class="page-header">
        <h1>Liste des tâches</h1>
        <a href="formulaire.php" class="btn btn-primary">+ Nouvelle tâche</a>
    </div>

    <!-- Barre de recherche (JS la filtre en temps réel) -->
    <input type="text" id="searchInput" placeholder="Rechercher une tâche..." class="search-bar">

    <table id="taskTable">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Priorité</th>
                <th>Échéance</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($tache = $result->fetch_assoc()): ?>
            <tr class="task-row">
                <td><?= htmlspecialchars($tache['titre']) ?></td>
                <td><?= htmlspecialchars($tache['description']) ?></td>
                <td><span class="badge badge-<?= $tache['statut'] ?>"><?= $tache['statut'] ?></span></td>
                <td><span class="badge badge-<?= $tache['priorite'] ?>"><?= $tache['priorite'] ?></span></td>
                <td><?= $tache['date_echeance'] ?? '—' ?></td>
                <td class="actions">
                    <a href="formulaire.php?id=<?= $tache['id'] ?>" class="btn-edit">Modifier</a>
                    <a href="crud/delete.php?id=<?= $tache['id'] ?>"
                       class="btn-delete"
                       onclick="return confirm('Supprimer cette tâche ?')">Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</main>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>