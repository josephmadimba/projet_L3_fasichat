<?php
namespace Entities;

class Doyen extends AdministrateurConvocable
{
    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash
    ) {
        // On passe 'doyen' comme rôle au parent (Utilisateur via AdministrateurConvocable)
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, 'doyen');
    }

    public function getTypeAffichage(): string
    {
        return 'Doyen';
    }
}