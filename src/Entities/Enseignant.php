<?php
namespace Entities;

class Enseignant extends Utilisateur
{
    // Exemple : un enseignant peut être lié à plusieurs cours plus tard (via une table relation)
    // Ici, on garde juste une propriété simple si besoin.
    private ?string $departement;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash,
        ?string $departement = null
    ) {
        // On passe 'enseignant' comme rôle au parent
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, 'enseignant');
        $this->departement = $departement;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function getTypeAffichage(): string
    {
        return 'Enseignant';
    }
}