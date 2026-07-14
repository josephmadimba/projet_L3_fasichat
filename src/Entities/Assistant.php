<?php
namespace Entities;

class Assistant extends Utilisateur
{
    // Un assistant partage surtout des privilèges de visualisation / publication pédagogique
    private ?string $departement;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash,
        ?string $departement = null
    ) {
        // On passe 'assistant' comme rôle au parent
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, 'assistant');
        $this->departement = $departement;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function getTypeAffichage(): string
    {
        return 'Assistant';
    }
}