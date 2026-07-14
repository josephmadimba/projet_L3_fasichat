<?php
// Chargement de l'autoload Composer pour accéder à toutes les classes
require_once __DIR__ . '/../vendor/autoload.php';

use Core\SessionManager;
use Services\AuthService;
use Repositories\UtilisateurRepository;


// On démarre la session (ou on la reprend)
SessionManager::start();

// On instancie les services dont on a besoin sur le tableau de bord
$authService     = new AuthService();
$utilisateurRepo = new UtilisateurRepository();

// Récupère l'utilisateur actuellement connecté (ou null si personne)
// AuthService::getUtilisateurConnecte() lit l'id en session et charge l'objet Utilisateur
$utilisateurConnecte = $authService->getUtilisateurConnecte();

// Variables pour gérer les messages du formulaire de création de compte
$erreurCreation   = null;
$feedbackCreation = null;

// Rôle courant simplifié (chaîne ou null)
$roleCourant = $utilisateurConnecte ? $utilisateurConnecte->getRole() : null;

$utilisateurs = $utilisateurRepo->trouverTous();
$utilisateurCount = is_countable($utilisateurs) ? count($utilisateurs) : 0;

// Traitement du formulaire de création de compte
// On vérifie qu'on est bien sur une requête POST et qu'on a l'action "creer_compte"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'creer_compte') {

    // Sécurité : seuls le Doyen et le Vice-Doyen ont le droit de créer un compte
    if (!$utilisateurConnecte || !in_array($roleCourant, ['doyen', 'vice_doyen'], true)) {
        $erreurCreation = "Accès refusé : seuls le Doyen et le Vice-Doyen peuvent créer des comptes.";
    } else {
        // On récupère les champs du formulaire
        $nom         = trim($_POST['nom'] ?? '');
        $prenom      = trim($_POST['prenom'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $motDePasse  = trim($_POST['mot_de_passe'] ?? '');
        $role        = trim($_POST['role'] ?? '');
        $promotionId = $_POST['promotion_id'] !== '' ? (int)$_POST['promotion_id'] : null;
        $departement = trim($_POST['departement'] ?? '');

        // Vérification simple : tous les champs obligatoires doivent être remplis
        if ($nom === '' || $prenom === '' || $email === '' || $motDePasse === '' || $role === '') {
            $erreurCreation = "Tous les champs obligatoires doivent être remplis.";
        } else {
            try {
                // On vérifie si un utilisateur existe déjà avec cet email
                $existant = $utilisateurRepo->trouverParEmail($email);
                if ($existant) {
                    $erreurCreation = "Un compte existe déjà avec cet email.";
                } else {
                    // On délègue la création à UtilisateurRepository
                    // qui se charge de hasher le mot de passe et d'insérer en base
                    $utilisateurRepo->creerUtilisateur(
                        $nom,
                        $prenom,
                        $email,
                        $motDePasse,
                        $role,
                        $promotionId,
                        $departement !== '' ? $departement : null
                    );
                    $feedbackCreation = "Compte créé avec succès.";
                }
            } catch (\Exception $e) {
                // En cas d'erreur (PDO, etc.), on affiche un message simple
                $erreurCreation = "Erreur lors de la création du compte : " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - FasiChat</title>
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
                <input type="search" placeholder="Rechercher" aria-label="Recherche">
            </div>
            <div class="button-group">
                <a href="logout.php" class="btn btn-secondary">Se déconnecter</a>
            </div>
        </header>

        <div class="main-layout">
            <aside class="sidebar">
                <h2>Navigation</h2>
                <ul class="nav-list">
                    <li><a class="has-icon" href="dashboard.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10.5z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Dashboard</span></a></li>
                    <li><a class="has-icon" href="messages.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Messagerie</span></a></li>
                    <li><a class="has-icon" href="valve.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 11v2h4l5 4V7L7 11H3z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Valve</span></a></li>
                    <li><a class="has-icon" href="mur_pedagogique.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M4 5v14a1 1 0 0 0 1 1h14V5H4z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Mur pédagogique</span></a></li>
                    <?php if (in_array($roleCourant, ['doyen', 'vice_doyen'], true)): ?>
                        <li><a class="has-icon" href="convocations.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3v4M8 3v4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Convocations</span></a></li>
                        <li><a class="has-icon" href="mes_convocations.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 8v5l3 2" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Mes convocations</span></a></li>
                        <li><a class="has-icon" href="utilisateurs.php"><span class="nav-icon"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 11a4 4 0 1 0-8 0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 20a6 6 0 0 1 12 0" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="nav-label">Utilisateurs</span></a></li>
                    <?php endif; ?>
                </ul>
                <?php if ($utilisateurConnecte): ?>
                    <div class="nav-meta">
                        <div class="status-badge">Connecté : <?= htmlspecialchars($utilisateurConnecte->getNomComplet(), ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="status-badge">Rôle : <?= htmlspecialchars($roleCourant, ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="status-badge">Comptes enregistrés : <?= $utilisateurCount; ?></div>
                    </div>
                <?php endif; ?>
            </aside>

            <main class="content">
                <section class="card reveal dashboard-hero">
                    <div class="page-headline">
                        <div>
                            <h1>Tableau de bord</h1>
                            <p>Bienvenue sur FasiChat, l'espace de collaboration de la FASI.</p>
                        </div>
                        <div class="page-actions">
                            <a href="messages.php" class="btn btn-primary">Ouvrir la messagerie</a>
                        </div>
                    </div>
                    <div class="hero-pill">Application web moderne • Interface mis à jour</div>
                </section>

                <div class="card-grid stats-grid reveal">
                    <article class="stat-card">
                        <span>👥</span>
                        <h3><?= $utilisateurCount; ?></h3>
                        <p>Utilisateurs inscrits</p>
                    </article>
                    <article class="stat-card">
                        <span>💬</span>
                        <h3>Messagerie</h3>
                        <p>Accédez aux conversations privées.</p>
                    </article>
                    <article class="stat-card">
                        <span>📢</span>
                        <h3>Valve</h3>
                        <p>Consultez les annonces officielles.</p>
                    </article>
                </div>

                <?php if ($utilisateurConnecte): ?>
                    <section class="card reveal">
                        <div class="page-headline">
                            <div>
                                <h2>Votre profil</h2>
                                <p>Role : <?= htmlspecialchars($roleCourant, ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </div>
                        <?php if (in_array($roleCourant, ['doyen', 'vice_doyen'], true)): ?>
                            <div class="form-block">
                                <?php if ($feedbackCreation): ?>
                                    <div class="alert"><?= htmlspecialchars($feedbackCreation, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>
                                <?php if ($erreurCreation): ?>
                                    <div class="alert alert-error"><?= htmlspecialchars($erreurCreation, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endif; ?>

                                <form method="post" class="card">
                                    <input type="hidden" name="action" value="creer_compte">
                                    <div class="form-group">
                                        <input type="text" id="nom" name="nom" placeholder=" " required>
                                        <label for="nom">Nom</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" id="prenom" name="prenom" placeholder=" " required>
                                        <label for="prenom">Prénom</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="email" id="email" name="email" placeholder=" " required>
                                        <label for="email">Email</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder=" " required>
                                        <label for="mot_de_passe">Mot de passe</label>
                                    </div>
                                    <div class="form-group">
                                        <select id="role" name="role" required>
                                            <option value="">Sélectionner le rôle</option>
                                            <option value="etudiant">Etudiant</option>
                                            <option value="enseignant">Enseignant</option>
                                            <option value="assistant">Assistant</option>
                                            <option value="doyen">Doyen</option>
                                            <option value="vice_doyen">Vice-doyen</option>
                                            <option value="apparitaire">Apparitaire</option>
                                        </select>
                                        <label for="role">Rôle</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="number" id="promotion_id" name="promotion_id" placeholder=" ">
                                        <label for="promotion_id">Promotion ID</label>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" id="departement" name="departement" placeholder=" ">
                                        <label for="departement">Département</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Créer le compte</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="alert">Votre accès est limité à l'espace utilisateur.</div>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>
            </main>
        </div>
    </div>
    <button class="back-to-top" type="button" aria-label="Retour en haut">↑</button>
</body>
</html>
