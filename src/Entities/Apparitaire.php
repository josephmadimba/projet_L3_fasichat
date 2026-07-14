<?php
namespace Entities;

class Apparitaire extends Utilisateur
{
    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash
    ) {
        // On passe 'apparitaire' comme rôle au parent
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, 'apparitaire');
    }

    public function getTypeAffichage(): string
    {
        return 'Apparitaire';
    }

    // Plus tard : tu pourras ajouter ici des méthodes liées à la gestion du Valve
    // par exemple: publierAnnonceValve(), modifierAnnonceValve(), supprimerAnnonceValve()
}