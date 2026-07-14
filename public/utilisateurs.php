<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Services\AuthService;
use Repositories\UtilisateurRepository;

SessionManager::start();

$authService = new AuthService();
$utilisateurRepo = new UtilisateurRepository();

// Vérifier qu'un utilisateur est connecté
$utilisateurConnecte = $authService->getUtilisateurConnecte();
if (!$utilisateurConnecte) {
    header('Location: login.php');
    exit;
}

// Vérifier que c'est bien un doyen ou vice_doyen
if (!in_array($utilisateurConnecte->getRole(), ['doyen', 'vice_doyen'], true)) {
    http_response_code(403);
    echo "Accès interdit : réservée au Doyen et au Vice-Doyen.";
    exit;
}

// Récupérer tous les utilisateurs
$utilisateurs = $utilisateurRepo->trouverTous();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs - FasiChat</title>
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
                <input type="search" placeholder="Rechercher un utilisateur" aria-label="Recherche d'utilisateur">
            </div>
            <div class="button-group">
                <a href="dashboard.php" class="btn">Retour au dashboard</a>
            </div>
        </header>

        <div class="main-layout">
            <aside class="sidebar">
                <h2>Administration</h2>
                <ul class="nav-list">
                    <li><a class="has-icon" href="dashboard.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10.5z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Dashboard</span></a></li>
                    <li><a class="has-icon" href="convocations.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3v4M8 3v4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Convocations</span></a></li>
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
                            <h1>Liste des utilisateurs</h1>
                            <p>Gérez les comptes existants et consultez les informations de chaque utilisateur.</p>
                        </div>
                    </div>
                    <div class="hero-pill">Administration • Gestion centralisée</div>
                </section>

                <section class="table-card reveal">
                    <?php if (empty($utilisateurs)): ?>
                        <div class="card">Aucun utilisateur trouvé.</div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom complet</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($utilisateurs as $u): ?>
                                    <tr>
                                        <td><?= (int)$u->getId(); ?></td>
                                        <td><?= htmlspecialchars($u->getPrenom() . ' ' . $u->getNom(), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars($u->getEmail(), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= htmlspecialchars($u->getRole(), ENT_QUOTES, 'UTF-8'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>
    <button class="back-to-top" type="button" aria-label="Retour en haut">↑</button>
</body>
</html>
