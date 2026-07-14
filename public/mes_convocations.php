<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Repositories\UtilisateurRepository;
use Services\ConvocationService;

SessionManager::start();

$userId = SessionManager::get('user_id');
if (!$userId) {
    header('Location: login.php');
    exit;
}

$utilisateurRepo     = new UtilisateurRepository();
$utilisateurConnecte = $utilisateurRepo->trouverParId((int)$userId);

if (!$utilisateurConnecte) {
    SessionManager::destroy();
    header('Location: login.php');
    exit;
}

$role = $utilisateurConnecte->getRole();
if ($role !== 'doyen' && $role !== 'vice_doyen') {
    http_response_code(403);
    echo "Accès interdit.";
    exit;
}

$service       = new ConvocationService();
$convocations  = $service->listerConvocationsParExpediteur($utilisateurConnecte->getId());
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes convocations</title>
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
                <h2>Mes convocations</h2>
                <ul class="nav-list">
                    <li><a class="has-icon" href="dashboard.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10.5z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Dashboard</span></a></li>
                    <li><a class="has-icon" href="convocations.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3v4M8 3v4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Nouvelle convocation</span></a></li>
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
                            <h1>Mes convocations</h1>
                            <p>Consultez l'historique de vos réunions envoyées.</p>
                        </div>
                    </div>
                    <div class="hero-pill">Historique centralisé • Suivi clair</div>
                </section>

                <section class="table-card reveal">
                    <?php if (empty($convocations)): ?>
                        <div class="card">Aucune convocation envoyée pour le moment.</div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Objet</th>
                                    <th>Date de réunion</th>
                                    <th>Lieu</th>
                                    <th>Message</th>
                                    <th>Date d'envoi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($convocations as $convocation): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($convocation->getObjet(), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= $convocation->getDateReunion()->format('d/m/Y H:i'); ?></td>
                                        <td><?= htmlspecialchars($convocation->getLieu(), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= nl2br(htmlspecialchars($convocation->getMessage() ?? '', ENT_QUOTES, 'UTF-8')); ?></td>
                                        <td><?= $convocation->getDateEnvoi()->format('d/m/Y H:i'); ?></td>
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
