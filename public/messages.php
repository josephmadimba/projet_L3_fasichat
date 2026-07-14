<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Services\AuthService;
use Services\MessageService;
use Services\FichierService;
use Repositories\UtilisateurRepository;
use Repositories\FichierRepository;

SessionManager::start();

// Services
$authService       = new AuthService();
$messageService    = new MessageService();
$fichierService    = new FichierService();
$utilisateurRepo   = new UtilisateurRepository();
$fichierRepo       = new FichierRepository();

$utilisateurConnecte = $authService->getUtilisateurConnecte();
if (!$utilisateurConnecte) {
    header('Location: login.php');
    exit;
}

$roleCourant   = $utilisateurConnecte->getRole();
$erreurMessage = null;
$feedbackMsg   = null;

// Traitement envoi message
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['action']) &&
    $_POST['action'] === 'envoyer_message'
) {
    $destinataireId = isset($_POST['destinataire_id']) ? (int)$_POST['destinataire_id'] : 0;
    $contenu        = trim($_POST['contenu'] ?? '');

    if ($destinataireId <= 0 || $contenu === '') {
        $erreurMessage = "Veuillez choisir un destinataire et saisir un message.";
    } else {
        $destinataire = $utilisateurRepo->trouverParId($destinataireId);
        if (!$destinataire) {
            $erreurMessage = "Destinataire introuvable.";
        } else {
            try {
                $message = $messageService->envoyerMessage($utilisateurConnecte, $destinataire, $contenu);
                if (!empty($_FILES['fichier']) && $_FILES['fichier']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $infosFichier = $fichierService->upload($_FILES['fichier']);
                    $fichierRepo->enregistrerPourMessage($message->getId(), $infosFichier);
                }
                $feedbackMsg = "Message envoyé avec succès.";
            } catch (\RuntimeException $e) {
                $erreurMessage = $e->getMessage();
            } catch (\Exception $e) {
                $erreurMessage = "Erreur lors de l'envoi du message : " . $e->getMessage();
            }
        }
    }
}

$utilisateurs = $utilisateurRepo->trouverTous();
$messagesRecus = $messageService->listerBoiteReception($utilisateurConnecte);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messagerie</title>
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
                <input type="search" placeholder="Chercher un contact" aria-label="Recherche de contact">
            </div>
            <div class="button-group">
                <a href="dashboard.php" class="btn">Retour au dashboard</a>
            </div>
        </header>

        <div class="main-layout">
            <aside class="sidebar">
                <h2>Contacts</h2>
                <ul class="nav-list">
                    <?php foreach ($utilisateurs as $u): ?>
                        <?php if ($u->getId() === $utilisateurConnecte->getId()) { continue; } ?>
                        <li>
                            <a href="#contact-<?= (int)$u->getId(); ?>">
                                <?= htmlspecialchars($u->getPrenom() . ' ' . $u->getNom(), ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <main class="content">
                <section class="card reveal dashboard-hero">
                    <div class="page-headline">
                        <div>
                            <h1>Messagerie</h1>
                            <p>Envoyez des messages à votre communauté FasiChat.</p>
                        </div>
                        <div class="page-actions">
                            <span class="status-badge">Rôle : <?= htmlspecialchars($roleCourant, ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </div>
                    <div class="hero-pill">Messagerie professionnelle • Échanges rapides</div>
                </section>

                <section class="card reveal">
                    <div class="form-block">
                        <?php if ($feedbackMsg): ?>
                            <div class="alert"><?= htmlspecialchars($feedbackMsg, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                        <?php if ($erreurMessage): ?>
                            <div class="alert alert-error"><?= htmlspecialchars($erreurMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                        <?php endif; ?>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="form-block">
                        <input type="hidden" name="action" value="envoyer_message">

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
                        <div class="form-group">
                            <input type="file" name="fichier" id="fichier" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.txt">
                            <label for="fichier">Fichier joint (optionnel)</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Envoyer</button>
                    </form>
                </section>

                <section class="post-feed reveal">
                    <?php if (empty($messagesRecus)): ?>
                        <div class="card">Aucun message pour le moment.</div>
                    <?php else: ?>
                        <?php foreach ($messagesRecus as $msg): ?>
                            <?php $attachments = $fichierRepo->trouverParMessageId($msg->getId()); ?>
                            <article class="message-card">
                                <div class="card-header">
                                    <div class="sender">
                                        <span class="avatar"><?= htmlspecialchars(substr($msg->getExpediteur()->getPrenom(), 0, 1), ENT_QUOTES, 'UTF-8'); ?></span>
                                        <div>
                                            <strong><?= htmlspecialchars($msg->getExpediteur()->getNomComplet(), ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <div class="meta-row">
                                                <span><?= htmlspecialchars($msg->getExpediteur()->getRole(), ENT_QUOTES, 'UTF-8'); ?></span>
                                                <span><?= $msg->getDateEnvoi()->format('d/m/Y H:i'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="body-text"><?= nl2br(htmlspecialchars($msg->getContenu(), ENT_QUOTES, 'UTF-8')); ?></div>
                                <?php if (!empty($attachments)): ?>
                                    <div class="meta-row">
                                        <strong>Pièces jointes :</strong>
                                        <?php foreach ($attachments as $attachment): ?>
                                            <span><a href="<?= htmlspecialchars($attachment['chemin'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank"><?= htmlspecialchars($attachment['nom_original'], ENT_QUOTES, 'UTF-8'); ?></a></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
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
