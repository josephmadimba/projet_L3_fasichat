<?php
namespace Entities;

/**
 * Message public (Étudiant <-> Enseignant/Assistant), visible par la promotion.
 */
class MessagePublic extends Message
{
    private int $promotionId;

    public function __construct(
        ?int $id,
        Utilisateur $expediteur,
        Utilisateur $destinataire,
        string $contenu,
        \DateTime $dateEnvoi,
        int $promotionId
    ) {
        parent::__construct($id, $expediteur, $destinataire, $contenu, $dateEnvoi);
        $this->promotionId = $promotionId;
    }

    public function getType(): string
    {
        return 'public';
    }

    public function getPromotionId(): int
    {
        return $this->promotionId;
    }
}