<?php
// Page d'accueil publique. Redirige les utilisateurs authentifiés.
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Services\AuthService;

SessionManager::start();

$authService = new AuthService();
$utilisateur = $authService->getUtilisateurConnecte();

if ($utilisateur) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>FasiChat — Bienvenue</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand has-logo"><img src="assets/img/logo.jpg" alt="FasiChat" class="brand-logo"><span class="brand-text">FasiChat</span></div>
            <div class="button-group">
                <a href="login.php" class="btn btn-primary">Se connecter</a>
            </div>
        </header>

        <main class="content">
            <section class="card reveal dashboard-hero hero">
                <div class="left">
                    <h1>FasiChat — Plateforme de collaboration FASI</h1>
                    <p>Messagerie, annonces officielles, mur pédagogique et gestion administrative — tout en un pour la Faculté des Sciences Informatiques.</p>
                    <div style="display:flex;gap:12px;margin-top:18px">
                        <a href="login.php" class="btn btn-primary">Se connecter</a>
                        <a href="login.php" class="btn">Découvrir</a>
                    </div>
                </div>
                <aside class="right">
                    <div class="card">
                        <h3>Avantages</h3>
                        <ul>
                            <li>Communication rapide</li>
                            <li>Gestion des annonces</li>
                            <li>Outils pédagogiques</li>
                        </ul>
                    </div>
                </aside>
                <div class="hero-pill">Plateforme unifiée • Design modernisé</div>
            </section>
        </main>
    </div>
</body>
</html>
