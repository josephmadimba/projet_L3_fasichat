<?php
namespace Entities;

/**
 * Représente un étudiant, qui est un Utilisateur avec en plus une promotion.
 */
class Etudiant extends Utilisateur
{
    private ?int $promotionId;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash,
        string $role,
        ?int $promotionId = null
    ) {
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, $role);
        $this->promotionId = $promotionId;
    }

    /**
     * Retourne l'id de la promotion (peut être null si non renseigné).
     */
    public function getPromotionId(): ?int
    {
        return $this->promotionId;
    }

    /**
     * Utilisé pour l'affichage dans certaines vues.
     */
    public function getTypeAffichage(): string
    {
        return 'etudiant';
    }
}