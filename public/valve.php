<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Services\AuthService;
use Repositories\ValveRepository;
use Entities\AnnonceValve;

SessionManager::start();

$authService = new AuthService();
$valveRepo   = new ValveRepository();

$utilisateurConnecte = $authService->getUtilisateurConnecte();

if (!$utilisateurConnecte) {
    header('Location: login.php');
    exit;
}

$roleCourant    = $utilisateurConnecte->getRole();
$estApparitaire = ($roleCourant === 'apparitaire');

$erreurValve   = null;
$feedbackValve = null;

if ($estApparitaire && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'creer_annonce') {
            $titre   = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $dateExp = trim($_POST['date_expiration'] ?? '');

            if ($titre === '' || $contenu === '') {
                throw new \RuntimeException("Titre et contenu sont obligatoires.");
            }

            $datePublication = new \DateTime();
            $dateExpiration  = $dateExp !== '' ? new \DateTime($dateExp) : null;

            $annonce = new AnnonceValve(
                null,
                $titre,
                $contenu,
                $datePublication,
                $dateExpiration
            );
            $valveRepo->creer($annonce);
            $feedbackValve = "Annonce créée avec succès.";

        } elseif ($action === 'modifier_annonce') {
            $id      = (int)($_POST['id'] ?? 0);
            $titre   = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $dateExp = trim($_POST['date_expiration'] ?? '');

            $annonce = $valveRepo->trouverParId($id);
            if (!$annonce) {
                throw new \RuntimeException("Annonce introuvable.");
            }

            if ($titre === '' || $contenu === '') {
                throw new \RuntimeException("Titre et contenu sont obligatoires.");
            }

            $annonce->setTitre($titre);
            $annonce->setContenu($contenu);
            $annonce->setDateExpiration(
                $dateExp !== '' ? new \DateTime($dateExp) : null
            );

            $valveRepo->mettreAJour($annonce);
            $feedbackValve = "Annonce mise à jour.";

        } elseif ($action === 'supprimer_annonce') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $valveRepo->supprimer($id);
                $feedbackValve = "Annonce supprimée.";
            }
        }
    } catch (\Exception $e) {
        $erreurValve = $e->getMessage();
    }
}

$annonces = $valveRepo->trouverToutes();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Valve - Annonces</title>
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
                <input type="search" placeholder="Rechercher une annonce" aria-label="Recherche d'annonce">
            </div>
            <div class="button-group">
                <a href="dashboard.php" class="btn">Retour au dashboard</a>
            </div>
        </header>

        <div class="main-layout">
            <aside class="sidebar">
                <h2>Valve</h2>
                <ul class="nav-list">
                    <li><a class="has-icon" href="#annonces"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 11v2h4l5 4V7L7 11H3z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Annonces</span></a></li>
                    <?php if ($estApparitaire): ?>
                        <li><a class="has-icon" href="#creation"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 5v14M5 12h14" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Nouvelle annonce</span></a></li>
                    <?php endif; ?>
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
                            <h1>Valve - Annonces officielles</h1>
                            <p>Consultez les annonces institutionnelles ou publiez en tant qu'apparitaire.</p>
                        </div>
                        <div class="page-actions">
                            <span class="status-badge"><?= $estApparitaire ? 'Accès éditeur' : 'Lecture seule'; ?></span>
                        </div>
                    </div>
                    <div class="hero-pill">Canal institutionnel • Informations centralisées</div>
                </section>

                <?php if ($feedbackValve): ?>
                    <div class="alert reveal"><?= htmlspecialchars($feedbackValve, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <?php if ($erreurValve): ?>
                    <div class="alert alert-error reveal"><?= htmlspecialchars($erreurValve, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <section class="post-feed reveal" id="annonces">
                    <?php if (empty($annonces)): ?>
                        <div class="card">Aucune annonce pour le moment.</div>
                    <?php else: ?>
                        <?php foreach ($annonces as $annonce): ?>
                            <article class="post-card">
                                <div class="card-header">
                                    <div class="sender">
                                        <span class="avatar">A</span>
                                        <div>
                                            <strong><?= htmlspecialchars($annonce->getTitre(), ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <div class="meta-row">
                                                <span>Publié le <?= $annonce->getDatePublication()->format('d/m/Y H:i'); ?></span>
                                                <span><?= $annonce->getDateExpiration() ? 'Expire le ' . $annonce->getDateExpiration()->format('d/m/Y H:i') : 'Sans date d\'expiration'; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="body-text"><?= nl2br(htmlspecialchars($annonce->getContenu(), ENT_QUOTES, 'UTF-8')); ?></div>
                                <?php if ($estApparitaire): ?>
                                    <div class="post-actions">
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="action" value="supprimer_annonce">
                                            <input type="hidden" name="id" value="<?= (int)$annonce->getId(); ?>">
                                            <button type="submit" class="btn">Supprimer</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>

                <?php if ($estApparitaire): ?>
                    <section class="card reveal" id="creation">
                        <h2>Créer une nouvelle annonce</h2>
                        <form method="post" class="form-block">
                            <input type="hidden" name="action" value="creer_annonce">
                            <div class="form-group">
                                <input type="text" id="titre" name="titre" placeholder=" " required>
                                <label for="titre">Titre</label>
                            </div>
                            <div class="form-group">
                                <textarea id="contenu" name="contenu" rows="5" placeholder=" " required></textarea>
                                <label for="contenu">Contenu</label>
                            </div>
                            <div class="form-group">
                                <input type="datetime-local" id="date_expiration" name="date_expiration" placeholder=" ">
                                <label for="date_expiration">Date d'expiration</label>
                            </div>
                            <button type="submit" class="btn btn-primary">Publier l'annonce</button>
                        </form>
                    </section>
                <?php endif; ?>
            </main>
        </div>
    </div>
    <button class="back-to-top" type="button" aria-label="Retour en haut">↑</button>
</body>
</html>
