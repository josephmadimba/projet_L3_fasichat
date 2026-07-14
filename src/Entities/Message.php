<?php
namespace Entities;

abstract class Message
{
    protected ?int $id;
    protected Utilisateur $expediteur;
    protected Utilisateur $destinataire;
    protected string $contenu;
    protected \DateTime $dateEnvoi;

    public function __construct(
        ?int $id,
        Utilisateur $expediteur,
        Utilisateur $destinataire,
        string $contenu,
        \DateTime $dateEnvoi
    ) {
        $this->id = $id;
        $this->expediteur = $expediteur;
        $this->destinataire = $destinataire;
        $this->contenu = $contenu;
        $this->dateEnvoi = $dateEnvoi;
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

    // Chaque type de message pourra indiquer son type (privé / public)
    abstract public function getType(): string;
}