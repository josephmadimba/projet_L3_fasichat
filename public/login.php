<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Services\AuthService;
use Core\SessionManager;

SessionManager::start();

// Si déjà connecté, on peut rediriger vers dashboard
if (SessionManager::get('user_id')) {
    header('Location: dashboard.php');
    exit;
}

$authService = new AuthService();
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = trim($_POST['mot_de_passe'] ?? '');

    if ($email === '' || $motDePasse === '') {
        $erreur = "Veuillez saisir l'email et le mot de passe.";
    } else {
        try {
            $authService->login($email, $motDePasse);
            header('Location: dashboard.php');
            exit;
        } catch (\RuntimeException $e) {
            $erreur = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - FasiChat</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <div class="loader-overlay" id="loader"><div class="loader-ring"></div></div>
    <div class="toast-container"></div>
    <div class="page-shell">
        <section class="card reveal dashboard-hero" style="max-width: 520px; margin: 0 auto;">
            <div class="page-headline">
                <div>
                    <h1>Connexion</h1>
                    <p>Accédez à votre espace FasiChat et restez connecté à la communauté.</p>
                </div>
            </div>
            <div class="hero-pill">Connexion sécurisée • Interface moderne</div>

            <?php if ($erreur): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="post" class="form-block">
                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder=" " required>
                    <label for="email">Email</label>
                </div>
                <div class="form-group">
                    <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder=" " required>
                    <label for="mot_de_passe">Mot de passe</label>
                </div>
                <button type="submit" class="btn btn-primary">Se connecter</button>
            </form>
        </section>
    </div>
</body>
</html>
