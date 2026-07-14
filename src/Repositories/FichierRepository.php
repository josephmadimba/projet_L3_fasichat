<?php
namespace Repositories;

use Core\Database;
use PDO;

class FichierRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
        $this->ensureDateAjoutColumn();
    }

    private function ensureDateAjoutColumn(): void
    {
        try {
            $checkSql = "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'fichiers' AND COLUMN_NAME = 'date_ajout'";
            $exists = (bool) $this->pdo->query($checkSql)->fetchColumn();

            if (!$exists) {
                $this->pdo->exec("ALTER TABLE fichiers ADD COLUMN date_ajout DATETIME NULL");
            }
        } catch (\Throwable $e) {
            // Ignore migration errors and keep the application working with the existing schema.
        }
    }

    public function enregistrerPourMessage(int $messageId, array $infosFichier): void
    {
        // Detect if the `date_ajout` column exists in the current database/table.
        $hasDateAjout = false;
        try {
            $checkSql = "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'fichiers' AND COLUMN_NAME = 'date_ajout'";
            $hasDateAjout = (bool) $this->pdo->query($checkSql)->fetchColumn();
        } catch (\Exception $e) {
            // If the query fails (older MySQL, permissions), fall back to false and proceed.
            $hasDateAjout = false;
        }

        if ($hasDateAjout) {
            $sql = "INSERT INTO fichiers 
                    (message_id, nom_original, nom_stocke, chemin, type_mime, taille_octets, date_ajout)
                    VALUES (:message_id, :nom_original, :nom_stocke, :chemin, :type_mime, :taille_octets, :date_ajout)";

            $params = [
                ':message_id'   => $messageId,
                ':nom_original' => $infosFichier['nom_original'],
                ':nom_stocke'   => $infosFichier['nom_stocke'],
                ':chemin'       => $infosFichier['chemin'],
                ':type_mime'    => $infosFichier['type_mime'],
                ':taille_octets'=> $infosFichier['taille_octets'],
                ':date_ajout'   => date('Y-m-d H:i:s'),
            ];
        } else {
            // Column absent — insert without date_ajout to remain compatible with existing DB schema.
            $sql = "INSERT INTO fichiers 
                    (message_id, nom_original, nom_stocke, chemin, type_mime, taille_octets)
                    VALUES (:message_id, :nom_original, :nom_stocke, :chemin, :type_mime, :taille_octets)";

            $params = [
                ':message_id'   => $messageId,
                ':nom_original' => $infosFichier['nom_original'],
                ':nom_stocke'   => $infosFichier['nom_stocke'],
                ':chemin'       => $infosFichier['chemin'],
                ':type_mime'    => $infosFichier['type_mime'],
                ':taille_octets'=> $infosFichier['taille_octets'],
            ];
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }

    public function trouverParMessageId(int $messageId): array
    {
        // Use id ordering to be compatible with databases that don't have `date_ajout`
        $sql = "SELECT * FROM fichiers WHERE message_id = :message_id ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':message_id' => $messageId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
