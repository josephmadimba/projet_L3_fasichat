<?php
namespace Entities;

class MessagePrive
{
    private ?int $id;
    private Utilisateur $expediteur;
    private Utilisateur $destinataire;
    private string $contenu;
    private \DateTime $dateEnvoi;
    private bool $lu;
    private bool $confidentiel;
    private string $type; // 'prive' ou 'public'

    public function __construct(
        ?int $id,
        Utilisateur $expediteur,
        Utilisateur $destinataire,
        string $contenu,
        \DateTime $dateEnvoi,
        bool $lu = false,
        bool $confidentiel = false,
        string $type = 'prive'
    ) {
        $this->id           = $id;
        $this->expediteur   = $expediteur;
        $this->destinataire = $destinataire;
        $this->contenu      = $contenu;
        $this->dateEnvoi    = $dateEnvoi;
        $this->lu           = $lu;
        $this->confidentiel = $confidentiel;
        $this->type         = $type;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getExpediteur(): Utilisateur
    {
        return $this->expediteur;
    }

    public function getDestinataire(): Utilisateur
    {
        return $this->destinataire;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function getDateEnvoi(): \DateTime
    {
        return $this->dateEnvoi;
    }

    public function isLu(): bool
    {
        return $this->lu;
    }

    public function isConfidentiel(): bool
    {
        return $this->confidentiel;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}