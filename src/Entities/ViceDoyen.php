<?php
namespace Entities;

class ViceDoyen extends AdministrateurConvocable
{
    // Le Vice-Doyen a les mêmes droits de convocation que le Doyen
    // et en plus il affecte les enseignants à des cours (ça sera géré ailleurs)
    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash
    ) {
        // On passe 'vice_doyen' comme rôle au parent
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, 'vice_doyen');
    }

    public function getTypeAffichage(): string
    {
        return 'Vice-Doyen';
    }
}