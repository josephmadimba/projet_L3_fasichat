<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Repositories\UtilisateurRepository;
use Services\ConvocationService;

// 1. Démarrer / reprendre la session
SessionManager::start();

// 2. Vérifier la connexion
$userId = SessionManager::get('user_id');
if (!$userId) {
    header('Location: login.php');
    exit;
}

// 3. Charger l'utilisateur connecté (objet Utilisateur)
$utilisateurRepo      = new UtilisateurRepository();
$utilisateurConnecte  = $utilisateurRepo->trouverParId((int)$userId);

if (!$utilisateurConnecte) {
    // Si l'utilisateur n'existe plus, on nettoie la session
    SessionManager::destroy();
    header('Location: login.php');
    exit;
}

// 4. Vérifier le rôle : seul Doyen ou Vice-Doyen a accès à cette page
$role = $utilisateurConnecte->getRole();
if ($role !== 'doyen' && $role !== 'vice_doyen') {
    http_response_code(403);
    echo "Accès interdit : page réservée au Doyen et au Vice-Doyen.";
    exit;
}

// 5. Instancier le service de convocation
$convocationService = new ConvocationService();
$feedback = null;
$erreur   = null;

// 6. Traitement du formulaire d'envoi de convocation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $objet        = trim($_POST['objet'] ?? '');
    $dateReunion  = trim($_POST['date_reunion'] ?? '');
    $heureReunion = trim($_POST['heure_reunion'] ?? '');
    $lieu         = trim($_POST['lieu'] ?? '');
    $message      = trim($_POST['message'] ?? '');

    if ($objet === '' || $dateReunion === '' || $heureReunion === '' || $lieu === '') {
        $erreur = "Veuillez remplir tous les champs obligatoires (objet, date, heure, lieu).";
    } else {
        try {
            $dt = new \DateTime($dateReunion . ' ' . $heureReunion);
            $convocationService->envoyerConvocation(
                $utilisateurConnecte,
                $objet,
                $dt,
                $message !== '' ? $message : null
            );
            $feedback = "Convocation envoyée à tous les enseignants et assistants.";
        } catch (\Exception $e) {
            $erreur = "Erreur lors de l'envoi de la convocation : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Convocations - FasiChat</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <div class="loader-overlay" id="loader"><div class="loader-ring"></div></div>
    <div class="toast-container"></div>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand has-logo"><img src="assets/img/logo.jpg" alt="FasiChat" class="brand-logo"><span class="brand-text">FasiChat</span></div>
            <div class="search-field">
                <input type="search" placeholder="Rechercher une convocation" aria-label="Recherche convocation">
            </div>
            <div class="button-group">
                <a href="dashboard.php" class="btn">Retour au dashboard</a>
            </div>
        </header>

        <div class="main-layout">
            <aside class="sidebar">
                <h2>Réunions</h2>
                <ul class="nav-list">
                    <li><a class="has-icon" href="dashboard.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10.5z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Dashboard</span></a></li>
                    <li><a class="has-icon" href="mes_convocations.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 8v5l3 2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Mes convocations</span></a></li>
                </ul>
                <div class="nav-meta">
                    <div class="status-badge">Connecté : <?= htmlspecialchars($utilisateurConnecte->getNomComplet(), ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="status-badge">Rôle : <?= htmlspecialchars($utilisateurConnecte->getRole(), ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </aside>

            <main class="content">
                <section class="card reveal dashboard-hero">
                    <div class="page-headline">
                        <div>
                            <h1>Envoyer une convocation</h1>
                            <p>Planifiez une réunion et informez rapidement les enseignants et assistants.</p>
                        </div>
                    </div>
                    <div class="hero-pill">Gestion des réunions • Workflow moderne</div>
                </section>

                <!-- Feedback handled by toasts for a cleaner UX -->

                <section class="card reveal">
                    <form method="post" class="form-block">
                        <div class="form-group">
                            <input type="text" id="objet" name="objet" placeholder=" " required>
                            <label for="objet">Objet de la réunion</label>
                        </div>
                        <div class="form-group">
                            <input type="date" id="date_reunion" name="date_reunion" placeholder=" " required>
                            <label for="date_reunion">Date prévue</label>
                        </div>
                        <div class="form-group">
                            <input type="time" id="heure_reunion" name="heure_reunion" placeholder=" " required>
                            <label for="heure_reunion">Heure prévue</label>
                        </div>
                        <div class="form-group">
                            <input type="text" id="lieu" name="lieu" placeholder=" " required>
                            <label for="lieu">Lieu ou lien de réunion</label>
                        </div>
                        <div class="form-group">
                            <textarea id="message" name="message" rows="5" placeholder=" "></textarea>
                            <label for="message">Message explicatif (facultatif)</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer la convocation</button>
                    </form>
                </section>
            </main>
        </div>
    </div>
    <button class="back-to-top" type="button" aria-label="Retour en haut">↑</button>
        <?php if ($feedback || $erreur): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                <?php if ($feedback): ?>
                    showToast(<?= json_encode($feedback, JSON_UNESCAPED_UNICODE); ?>, 'success');
                <?php endif; ?>
                <?php if ($erreur): ?>
                    showToast(<?= json_encode($erreur, JSON_UNESCAPED_UNICODE); ?>, 'error');
                <?php endif; ?>
            });
        </script>
        <?php endif; ?>
</body>
</html>
