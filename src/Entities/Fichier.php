<?php
namespace Entities;

class Fichier
{
    private ?int $id;
    private int $messageId;
    private string $nomOriginal;
    private string $nomStocke;
    private string $chemin;
    private string $typeMime;
    private int $tailleOctets;
    private \DateTime $dateAjout;

    public function __construct(
        ?int $id,
        int $messageId,
        string $nomOriginal,
        string $nomStocke,
        string $chemin,
        string $typeMime,
        int $tailleOctets,
        \DateTime $dateAjout
    ) {
        $this->id = $id;
        $this->messageId = $messageId;
        $this->nomOriginal = $nomOriginal;
        $this->nomStocke = $nomStocke;
        $this->chemin = $chemin;
        $this->typeMime = $typeMime;
        $this->tailleOctets = $tailleOctets;
        $this->dateAjout = $dateAjout;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMessageId(): int
    {
        return $this->messageId;
    }

    public function getNomOriginal(): string
    {
        return $this->nomOriginal;
    }

    public function getNomStocke(): string
    {
        return $this->nomStocke;
    }

    public function getChemin(): string
    {
        return $this->chemin;
    }

    public function getTypeMime(): string
    {
        return $this->typeMime;
    }

    public function getTailleOctets(): int
    {
        return $this->tailleOctets;
    }

    public function getDateAjout(): \DateTime
    {
        return $this->dateAjout;
    }

    public function getCategorie(): string
    {
        if (str_starts_with($this->typeMime, 'image/')) {
            return 'image';
        }

        if (str_starts_with($this->typeMime, 'video/')) {
            return 'video';
        }

        return 'document';
    }
}
