<?php
namespace Services;

use Entities\Utilisateur;
use Entities\MessagePrive;
use Repositories\MessageRepository;

class MessageService
{
    private MessageRepository $messageRepository;

    public function __construct()
    {
        $this->messageRepository = new MessageRepository();
    }

    /**
     * Envoie un message en respectant les grandes règles du TP FasiChat.
     *
     * Règles prises en compte :
     * - Doyen <-> Vice-Doyen : message privé, confidentiel
     * - Étudiant <-> Étudiant : message privé
     * - Enseignant <-> Enseignant : message privé
     * - Étudiant <-> Enseignant : message public (mur pédagogique)
     * - Enseignant / Assistant entre eux : message privé
     * - Doyen / Vice-Doyen vers n'importe qui (hors convocations) : message privé
     *
     * Pour l'instant, on ne vérifie pas encore que deux étudiants sont dans la même promotion
     * (pas d'appel à getPromotionId(), pour éviter ton erreur).
     */
    public function envoyerMessage(Utilisateur $expediteur, Utilisateur $destinataire, string $contenu): MessagePrive
    {
        $roleExp = $expediteur->getRole();  // Assure-toi que Utilisateur a bien getRole()
        $roleDes = $destinataire->getRole();

        // 1. Doyen <-> Vice-Doyen : privé, confidentiel
        if ($this->estDoyenOuViceDoyen($roleExp) && $this->estDoyenOuViceDoyen($roleDes)) {
            $message = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenu,
                new \DateTime(),
                false,     // lu
                true,      // confidentiel
                'prive'    // type
            );
            return $this->messageRepository->sauvegarder($message);
        }

        // 2. Étudiant <-> Étudiant : privé (sans vérifier la promotion pour l'instant)
        if ($roleExp === 'etudiant' && $roleDes === 'etudiant') {
            $message = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenu,
                new \DateTime(),
                false,
                false,
                'prive'
            );
            return $this->messageRepository->sauvegarder($message);
        }

        // 3. Enseignant <-> Enseignant : privé
        if ($roleExp === 'enseignant' && $roleDes === 'enseignant') {
            $message = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenu,
                new \DateTime(),
                false,
                false,
                'prive'
            );
            return $this->messageRepository->sauvegarder($message);
        }

        // 4. Étudiant <-> Enseignant : public (mur pédagogique)
        if ($this->estEtudiantEnseignant($roleExp, $roleDes)) {
            // Ici on utilise type = 'public' pour pouvoir afficher ces messages sur un mur pédagogique
            $message = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenu,
                new \DateTime(),
                false,
                false,
                'public'
            );
            return $this->messageRepository->sauvegarder($message);
        }

        // 5. Enseignant / Assistant entre eux : privé
        if (in_array($roleExp, ['enseignant', 'assistant'], true)
            && in_array($roleDes, ['enseignant', 'assistant'], true)) {

            $message = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenu,
                new \DateTime(),
                false,
                false,
                'prive'
            );
            return $this->messageRepository->sauvegarder($message);
        }

        // 6. Doyen / Vice-Doyen -> n'importe qui (hors convocations) : privé
        if ($this->estDoyenOuViceDoyen($roleExp)) {
            $message = new MessagePrive(
                null,
                $expediteur,
                $destinataire,
                $contenu,
                new \DateTime(),
                false,
                false,
                'prive'
            );
            return $this->messageRepository->sauvegarder($message);
        }

        // Si aucune règle ci-dessus ne s'applique, on bloque
        throw new \RuntimeException(
            "Vous n'êtes pas autorisé à envoyer un message dans cette configuration (rôles)."
        );
    }

    private function estDoyenOuViceDoyen(string $role): bool
    {
        return $role === 'doyen' || $role === 'vice_doyen';
    }

    private function estEtudiantEnseignant(string $roleA, string $roleB): bool
    {
        return ($roleA === 'etudiant' && $roleB === 'enseignant')
            || ($roleA === 'enseignant' && $roleB === 'etudiant');
    }
    
    public function listerBoiteReception(Utilisateur $utilisateur): array
    {
        return $this->messageRepository->trouverParDestinataire($utilisateur->getId());
    }
}
