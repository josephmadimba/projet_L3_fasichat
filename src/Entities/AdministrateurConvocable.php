<?php
namespace Entities;

use Services\ConvocationService;

/**
 * Classe abstraite pour les administrateurs qui ont le droit
 * de convoquer des réunions (Doyen et Vice-Doyen).
 */
abstract class AdministrateurConvocable extends Utilisateur
{
    protected ConvocationService $convocationService;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseHash,
        string $role
    ) {
        // Appel du constructeur de Utilisateur
        parent::__construct($id, $nom, $prenom, $email, $motDePasseHash, $role);
    }

    public function setConvocationService(ConvocationService $service): void
    {
        $this->convocationService = $service;
    }

    public function convoquer(
        string $objet,
        string $dateHeure,
        string $lieuOuLien,
        ?string $messageExplicatif = null
    ): void {
        if (!isset($this->convocationService)) {
            throw new \RuntimeException('ConvocationService non défini pour ' . static::class);
        }

        $this->convocationService->creerConvocationCollective(
            $this,
            $objet,
            $dateHeure,
            $lieuOuLien,
            $messageExplicatif
        );
    }
}