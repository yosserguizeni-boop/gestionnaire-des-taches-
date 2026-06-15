// ============================================================
// 1. RECHERCHE DYNAMIQUE dans le tableau
// ============================================================
const searchInput = document.getElementById('searchInput');
const taskTable   = document.getElementById('taskTable');

if (searchInput && taskTable) {
    searchInput.addEventListener('input', function () {
        const filtre = this.value.toLowerCase().trim();
        const lignes = taskTable.querySelectorAll('tbody .task-row');

        lignes.forEach(function (ligne) {
            // Chercher dans tout le texte de la ligne
            const texte = ligne.textContent.toLowerCase();
            ligne.style.display = texte.includes(filtre) ? '' : 'none';
        });
    });
}

// ============================================================
// 2. VALIDATION DU FORMULAIRE côté client
// ============================================================
const taskForm = document.getElementById('taskForm');

if (taskForm) {
    taskForm.addEventListener('submit', function (e) {
        let valide = true;

        // Vider les anciens messages d'erreur
        document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');

        // Vérifier le titre
        const titreInput = document.getElementById('titre');
        if (!titreInput.value.trim()) {
            document.getElementById('error-titre').textContent = 'Le titre est obligatoire.';
            titreInput.focus();
            valide = false;
        } else if (titreInput.value.trim().length < 3) {
            document.getElementById('error-titre').textContent = 'Le titre doit avoir au moins 3 caractères.';
            valide = false;
        }

        // Vérifier la date (ne doit pas être dans le passé)
        const dateInput = document.getElementById('date_echeance');
        if (dateInput && dateInput.value) {
            const dateChoisie  = new Date(dateInput.value);
            const aujourd_hui  = new Date();
            aujourd_hui.setHours(0, 0, 0, 0); // comparer la date seule
            if (dateChoisie < aujourd_hui) {
                // Pas d'erreur bloquante, juste une confirmation
                if (!confirm("La date d'échéance est dans le passé. Continuer ?")) {
                    valide = false;
                }
            }
        }

        // Si invalide, bloquer l'envoi
        if (!valide) {
            e.preventDefault();
        }
    });
}

// ============================================================
// 3. MESSAGES DE SUCCÈS (depuis l'URL ?success=1)
// ============================================================
window.addEventListener('DOMContentLoaded', function () {
    const params = new URLSearchParams(window.location.search);
    const messages = {
        '1': '✅ Tâche ajoutée avec succès !',
        '2': '✏️ Tâche modifiée avec succès !',
        '3': '🗑️ Tâche supprimée.'
    };
    const msg = messages[params.get('success')];
    if (msg) {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.textContent = msg;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});