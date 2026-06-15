<?php
include 'db_connect.php';
include 'includes/header.php';

$tache = null;
$mode  = 'creation'; // 'creation' ou 'modification'

// Si on reçoit un id, on charge la tâche existante
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $mode = 'modification';
    $stmt = $conn->prepare("SELECT * FROM taches WHERE id = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $tache = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<main>
    <h1><?= $mode === 'creation' ? 'Nouvelle tâche' : 'Modifier la tâche' ?></h1>

    <!-- Le formulaire envoie vers le bon script CRUD -->
    <form id="taskForm" method="POST"
          action="<?= $mode === 'creation' ? 'crud/create.php' : 'crud/update.php' ?>">

        <?php if ($mode === 'modification'): ?>
            <input type="hidden" name="id" value="<?= $tache['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" required maxlength="100"
                   value="<?= htmlspecialchars($tache['titre'] ?? '') ?>">
            <span class="error-msg" id="error-titre"></span>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($tache['description'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="statut">Statut</label>
                <select id="statut" name="statut">
                    <?php foreach (['en_attente','en_cours','terminee'] as $s): ?>
                        <option value="<?= $s ?>"
                            <?= ($tache['statut'] ?? 'en_attente') === $s ? 'selected' : '' ?>>
                            <?= ucfirst(str_replace('_', ' ', $s)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="priorite">Priorité</label>
                <select id="priorite" name="priorite">
                    <?php foreach (['basse','moyenne','haute'] as $p): ?>
                        <option value="<?= $p ?>"
                            <?= ($tache['priorite'] ?? 'moyenne') === $p ? 'selected' : '' ?>>
                            <?= ucfirst($p) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="date_echeance">Date d'échéance</label>
                <input type="date" id="date_echeance" name="date_echeance"
                       value="<?= $tache['date_echeance'] ?? '' ?>">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $mode === 'creation' ? 'Ajouter la tâche' : 'Enregistrer les modifications' ?>
        </button>
        <a href="affichage.php" class="btn btn-secondary">Annuler</a>
    </form>
</main>

<?php
$conn->close();
include 'includes/footer.php';
?>