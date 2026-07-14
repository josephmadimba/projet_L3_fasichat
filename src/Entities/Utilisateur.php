<?php
namespace Entities;

class Utilisateur
{
    private ?int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $role;
    private string $motDePasseHash; // mot de passe haché stocké en base

    public function __construct(
        ?int $id,
        string $nom,
        string $prenom,
        string $email,
        string $role,
        string $motDePasseHash
    ) {
        $this->id             = $id;
        $this->nom            = $nom;
        $this->prenom         = $prenom;
        $this->email          = $email;
        $this->role           = $role;
        $this->motDePasseHash = $motDePasseHash;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getMotDePasseHash(): string
    {
        return $this->motDePasseHash;
    }

    /**
     * Vérifie si le mot de passe en clair correspond au hash stocké.
     */
    public function verifierMotDePasse(string $motDePasseClair): bool
    {
        return password_verify($motDePasseClair, $this->motDePasseHash);
    }
}