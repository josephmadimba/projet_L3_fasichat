<?php
namespace Services;

use Core\Database;
use Entities\AnnonceValve;
use PDO;

/**
 * Service métier pour le Valve.
 * Ici on ne passe pas par un Repository séparé pour simplifier,
 * on utilise directement PDO via Core\Database.
 */
class ValveService
{
    private PDO $pdo;
    private string $table = 'AnnonceValve'; // nom EXACT de ta table MySQL

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Crée une nouvelle annonce sur le Valve.
     */
    public function creerAnnonce(
        int $utilisateurId,
        string $titre,
        string $contenu,
        ?string $dateExpiration // format 'Y-m-d' ou null
    ): void {
        $sql = "INSERT INTO {$this->table}
                (utilisateur_id, titre, contenu, date_publication, date_expiration)
                VALUES (:utilisateur_id, :titre, :contenu, :date_publication, :date_expiration)";
        $stmt = $this->pdo->prepare($sql);

        $datePublication    = date('Y-m-d H:i:s');
        $dateExpirationFull = $dateExpiration ? $dateExpiration . ' 00:00:00' : null;

        $stmt->execute([
            'utilisateur_id'   => $utilisateurId,
            'titre'            => $titre,
            'contenu'          => $contenu,
            'date_publication' => $datePublication,
            'date_expiration'  => $dateExpirationFull,
        ]);
    }

    /**
     * Supprime une annonce par son id.
     */
    public function supprimerAnnonce(int $id): void
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    /**
     * Liste toutes les annonces non expirées (actives), triées par date de publication décroissante.
     *
     * @return AnnonceValve[]
     */
    public function listerAnnoncesActives(): array
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE date_expiration IS NULL
                   OR date_expiration >= NOW()
                ORDER BY date_publication DESC";
        $stmt = $this->pdo->query($sql);

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->hydraterAnnonce($row);
        }

        return $result;
    }

    /**
     * Transforme une ligne SQL en objet AnnonceValve.
     */
    private function hydraterAnnonce(array $row): AnnonceValve
    {
        $datePublication = new \DateTime($row['date_publication']);
        $dateExpiration  = null;

        if (!empty($row['date_expiration'])) {
            $dateExpiration = new \DateTime($row['date_expiration']);
        }

        return new AnnonceValve(
            (int)$row['id'],
            (int)$row['utilisateur_id'],
            $row['titre'],
            $row['contenu'],
            $datePublication,
            $dateExpiration
        );
    }
}