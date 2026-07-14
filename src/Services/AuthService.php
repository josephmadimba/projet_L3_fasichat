<?php
namespace Services;

use Repositories\UtilisateurRepository;
use Core\SessionManager;
use Entities\Utilisateur;

class AuthService
{
    private UtilisateurRepository $utilisateurRepository;

    public function __construct()
    {
        $this->utilisateurRepository = new UtilisateurRepository();
    }

    /**
     * Tente de connecter un utilisateur.
     * @throws \RuntimeException en cas d'échec.
     */
    public function login(string $email, string $motDePasseClair): Utilisateur
    {
        $utilisateur = $this->utilisateurRepository->trouverParEmail($email);

        if (!$utilisateur) {
            throw new \RuntimeException("Identifiants invalides.");
        }

        if (!$utilisateur->verifierMotDePasse($motDePasseClair)) {
            throw new \RuntimeException("Identifiants invalides.");
        }

        // Authentification OK : on stocke l'id et le rôle en session
        SessionManager::start();
        SessionManager::set('user_id', $utilisateur->getId());
        SessionManager::set('user_role', $utilisateur->getRole());

        return $utilisateur;
    }

    public function logout(): void
    {
        SessionManager::start();
        SessionManager::destroy();
    }

    public function getUtilisateurConnecte(): ?Utilisateur
    {
        SessionManager::start();
        $userId = SessionManager::get('user_id');

        if (!$userId) {
            return null;
        }

        return $this->utilisateurRepository->trouverParId((int)$userId);
    }
}