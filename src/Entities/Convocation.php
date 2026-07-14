<?php
namespace Entities;

class Convocation
{
    private ?int $id;
    private Utilisateur $expediteur;
    private string $objet;
    private \DateTime $dateReunion;
    private string $lieu;
    private ?string $message;
    private \DateTime $dateEnvoi;

    public function __construct(
        ?int $id,
        Utilisateur $expediteur,
        string $objet,
        \DateTime $dateReunion,
        string $lieu,
        ?string $message,
        \DateTime $dateEnvoi
    ) {
        $this->id          = $id;
        $this->expediteur  = $expediteur;
        $this->objet       = $objet;
        $this->dateReunion = $dateReunion;
        $this->lieu        = $lieu;
        $this->message     = $message;
        $this->dateEnvoi   = $dateEnvoi;
    }

    public function getId(): ?int { return $this->id; }

    public function getExpediteur(): Utilisateur { return $this->expediteur; }

    public function getObjet(): string { return $this->objet; }

    public function getDateReunion(): \DateTime { return $this->dateReunion; }

    public function getLieu(): string { return $this->lieu; }

    public function getMessage(): ?string { return $this->message; }

    public function getDateEnvoi(): \DateTime { return $this->dateEnvoi; }
}