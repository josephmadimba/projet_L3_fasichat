<?php
namespace Entities;

class AnnonceValve
{
    private ?int $id;
    private string $titre;
    private string $contenu;
    private \DateTime $datePublication;
    private ?\DateTime $dateExpiration;

    public function __construct(
        ?int $id,
        string $titre,
        string $contenu,
        \DateTime $datePublication,
        ?\DateTime $dateExpiration
    ) {
        $this->id              = $id;
        $this->titre           = $titre;
        $this->contenu         = $contenu;
        $this->datePublication = $datePublication;
        $this->dateExpiration  = $dateExpiration;
    }

    public function getId(): ?int               { return $this->id; }
    public function getTitre(): string          { return $this->titre; }
    public function getContenu(): string        { return $this->contenu; }
    public function getDatePublication(): \DateTime { return $this->datePublication; }
    public function getDateExpiration(): ?\DateTime { return $this->dateExpiration; }

    public function setTitre(string $titre): void       { $this->titre = $titre; }
    public function setContenu(string $contenu): void   { $this->contenu = $contenu; }
    public function setDateExpiration(?\DateTime $d): void { $this->dateExpiration = $d; }
}