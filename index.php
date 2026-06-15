<?php include 'includes/header.php'; ?>

<main>
    <section class="hero">
        <h1>Gestionnaire de Tâches</h1>
        <p>Organisez vos tâches facilement : ajoutez, modifiez, supprimez et suivez leur avancement.</p>
        <div class="hero-buttons">
            <a href="affichage.php" class="btn btn-primary">Voir toutes les tâches</a>
            <a href="formulaire.php" class="btn btn-secondary">Ajouter une tâche</a>
        </div>
    </section>

    <section class="stats">
        <?php
        include 'db_connect.php';

        // Compter les tâches par statut (requête préparée simple ici)
        $result = $conn->query("SELECT statut, COUNT(*) as total FROM taches GROUP BY statut");
        while ($row = $result->fetch_assoc()) {
            $label = [
                'en_attente' => 'En attente',
                'en_cours'   => 'En cours',
                'terminee'   => 'Terminées'
            ][$row['statut']] ?? $row['statut'];
            echo "<div class='stat-card'>
                    <span class='stat-number'>{$row['total']}</span>
                    <span class='stat-label'>{$label}</span>
                  </div>";
        }
        $conn->close();
        ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>