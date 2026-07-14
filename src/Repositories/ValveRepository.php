<?php
namespace Repositories;

use Core\Database;
use PDO;
use Entities\AnnonceValve;

class ValveRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Récupère toutes les annonces du valve.
     *
     * @return AnnonceValve[]
     */
    public function trouverToutes(): array
    {
        $sql = "SELECT * FROM annoncevalve ORDER BY date_publication DESC";
        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $annonces = [];
        foreach ($rows as $row) {
            $annonces[] = new AnnonceValve(
                (int)$row['id'],
                $row['titre'],
                $row['contenu'],
                new \DateTime($row['date_publication']),
                $row['date_expiration'] ? new \DateTime($row['date_expiration']) : null
            );
        }

        return $annonces;
    }

    public function trouverParId(int $id): ?AnnonceValve
    {
        $sql = "SELECT * FROM annoncevalve WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new AnnonceValve(
            (int)$row['id'],
            $row['titre'],
            $row['contenu'],
            new \DateTime($row['date_publication']),
            $row['date_expiration'] ? new \DateTime($row['date_expiration']) : null
        );
    }

    public function creer(AnnonceValve $annonce): void
    {
        $sql = "INSERT INTO annoncevalve (titre, contenu, date_publication, date_expiration)
                VALUES (:titre, :contenu, :date_publication, :date_expiration)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':titre'            => $annonce->getTitre(),
            ':contenu'          => $annonce->getContenu(),
            ':date_publication' => $annonce->getDatePublication()->format('Y-m-d H:i:s'),
            ':date_expiration'  => $annonce->getDateExpiration()
                ? $annonce->getDateExpiration()->format('Y-m-d H:i:s')
                : null,
        ]);
    }

    public function mettreAJour(AnnonceValve $annonce): void
    {
        $sql = "UPDATE annoncevalve
                SET titre = :titre,
                    contenu = :contenu,
                    date_expiration = :date_expiration
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id'              => $annonce->getId(),
            ':titre'           => $annonce->getTitre(),
            ':contenu'         => $annonce->getContenu(),
            ':date_expiration' => $annonce->getDateExpiration()
                ? $annonce->getDateExpiration()->format('Y-m-d H:i:s')
                : null,
        ]);
    }

    public function supprimer(int $id): void
    {
        $sql = "DELETE FROM annoncevalve WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}