<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Services\AuthService;
use Repositories\UtilisateurRepository;
use Repositories\MessageRepository;
use Services\MessageService;

SessionManager::start();

$authService       = new AuthService();
$utilisateurRepo   = new UtilisateurRepository();
$messageRepository = new MessageRepository();
$messageService    = new MessageService();

$utilisateurConnecte = $authService->getUtilisateurConnecte();

if (!$utilisateurConnecte) {
    header('Location: login.php');
    exit;
}

$roleCourant = $utilisateurConnecte->getRole();
$erreurMur   = null;
$feedbackMur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['action'])
    && $_POST['action'] === 'publier_mur') {

    $destinataireId = isset($_POST['destinataire_id']) ? (int)$_POST['destinataire_id'] : 0;
    $contenu        = trim($_POST['contenu'] ?? '');

    if ($destinataireId <= 0 || $contenu === '') {
        $erreurMur = "Veuillez choisir un destinataire et saisir un message.";
    } else {
        $destinataire = $utilisateurRepo->trouverParId($destinataireId);
        if (!$destinataire) {
            $erreurMur = "Destinataire introuvable.";
        } else {
            try {
                $messageService->envoyerMessage($utilisateurConnecte, $destinataire, $contenu);
                $feedbackMur = "Message envoyé sur le mur (ou en privé selon les rôles).";
            } catch (\RuntimeException $e) {
                $erreurMur = $e->getMessage();
            } catch (\Exception $e) {
                $erreurMur = "Erreur lors de l'envoi du message : " . $e->getMessage();
            }
        }
    }
}

$messagesPublics = $messageRepository->trouverMessagesPublics();
$utilisateurs = $utilisateurRepo->trouverTous();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mur pédagogique</title>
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
                <input type="search" placeholder="Rechercher un post" aria-label="Recherche de post">
            </div>
            <div class="button-group">
                <a href="dashboard.php" class="btn">Retour au dashboard</a>
            </div>
        </header>

        <div class="main-layout">
            <aside class="sidebar">
                <h2>Publier</h2>
                <ul class="nav-list">
                    <li><a class="has-icon" href="#form-post"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 5v6l4 2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Nouveau message</span></a></li>
                    <li><a class="has-icon" href="#publics"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 12h18M3 6h18M3 18h12" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Messages publics</span></a></li>
                    <li><a class="has-icon" href="messages.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Messagerie</span></a></li>
                </ul>
                <div class="nav-meta">
                    <div class="status-badge">Connecté : <?= htmlspecialchars($utilisateurConnecte->getNomComplet(), ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="status-badge">Rôle : <?= htmlspecialchars($roleCourant, ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </aside>

            <main class="content">
                <section class="card reveal dashboard-hero">
                    <div class="page-headline">
                        <div>
                            <h1>Mur pédagogique</h1>
                            <p>Partagez des informations publiques à destination de la promotion et de l'équipe pédagogique.</p>
                        </div>
                        <div class="page-actions">
                            <span class="status-badge">Rôle : <?= htmlspecialchars($roleCourant, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                    <div class="hero-pill">Publication rapide • Communication interne</div>
                </section>

                <section class="card reveal" id="form-post">
                    <?php if ($feedbackMur): ?>
                        <div class="alert"><?= htmlspecialchars($feedbackMur, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                    <?php if ($erreurMur): ?>
                        <div class="alert alert-error"><?= htmlspecialchars($erreurMur, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <form method="post" class="form-block">
                        <input type="hidden" name="action" value="publier_mur">

                        <div class="form-group">
                            <select name="destinataire_id" id="destinataire_id" required>
                                <option value="">Choisir un destinataire</option>
                                <?php foreach ($utilisateurs as $u): ?>
                                    <?php if ($u->getId() === $utilisateurConnecte->getId()) continue; ?>
                                    <option value="<?= (int)$u->getId(); ?>">
                                        <?= htmlspecialchars($u->getPrenom() . ' ' . $u->getNom() . ' (' . $u->getRole() . ')', ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="destinataire_id">Destinataire</label>
                        </div>

                        <div class="form-group">
                            <textarea name="contenu" id="contenu" rows="4" placeholder=" " required></textarea>
                            <label for="contenu">Message</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Publier sur le mur</button>
                    </form>
                </section>

                <section class="post-feed reveal" id="publics">
                    <?php if (empty($messagesPublics)): ?>
                        <div class="card">Aucun message public pour le moment.</div>
                    <?php else: ?>
                        <?php foreach ($messagesPublics as $m): ?>
                            <article class="post-card">
                                <div class="card-header">
                                    <div class="sender">
                                        <span class="avatar"><?= htmlspecialchars(substr($m['expediteur_prenom'], 0, 1), ENT_QUOTES, 'UTF-8'); ?></span>
                                        <div>
                                            <strong><?= htmlspecialchars($m['expediteur_prenom'] . ' ' . $m['expediteur_nom'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <div class="meta-row">
                                                <span>À <?= htmlspecialchars($m['destinataire_prenom'] . ' ' . $m['destinataire_nom'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                <span><?= htmlspecialchars($m['date_envoi'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="body-text"><?= nl2br(htmlspecialchars($m['contenu'], ENT_QUOTES, 'UTF-8')); ?></div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>
    <button class="back-to-top" type="button" aria-label="Retour en haut">↑</button>
</body>
</html>
