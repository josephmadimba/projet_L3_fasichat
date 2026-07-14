<?php
namespace Repositories;

use Core\Database;
use PDO;
use Entities\MessagePrive;

class MessageRepository
{
    private PDO $pdo;
    private UtilisateurRepository $utilisateurRepository;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
        $this->utilisateurRepository = new UtilisateurRepository();
    }

    /**
     * Enregistre un message (privé ou public) en base.
     */
    public function sauvegarder(MessagePrive $message): MessagePrive
    {
        $sql = "INSERT INTO messages 
                (expediteur_id, destinataire_id, type, contenu, date_envoi, promotion_id, confidentiel)
                VALUES (:expediteur_id, :destinataire_id, :type, :contenu, :date_envoi, :promotion_id, :confidentiel)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':expediteur_id'   => $message->getExpediteur()->getId(),
            ':destinataire_id' => $message->getDestinataire()->getId(),
            ':type'            => $message->getType(),
            ':contenu'         => $message->getContenu(),
            ':date_envoi'      => $message->getDateEnvoi()->format('Y-m-d H:i:s'),
            ':promotion_id'    => null, // tu pourras l'utiliser plus tard si besoin
            ':confidentiel'    => $message->isConfidentiel() ? 1 : 0,
        ]);

        $messageId = (int) $this->pdo->lastInsertId();
        $message->setId($messageId);

        return $message;
    }

    /**
     * Alias pour retrouver les messages reçus par destinataire.
     *
     * @return MessagePrive[]
     */
    public function trouverParDestinataire(int $idDestinataire): array
    {
        return $this->trouverMessagesRecus($idDestinataire);
    }

    /**
     * Messages privés reçus par un utilisateur.
     *
     * @return MessagePrive[]
     */
    public function trouverMessagesRecus(int $idDestinataire): array
    {
        $sql = "SELECT * 
                FROM messages
                WHERE destinataire_id = :id_destinataire
                  AND type = 'prive'
                ORDER BY date_envoi DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_destinataire' => $idDestinataire]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $messages = [];
        foreach ($rows as $row) {
            $expediteur   = $this->utilisateurRepository->trouverParId((int) $row['expediteur_id']);
            $destinataire = $this->utilisateurRepository->trouverParId((int) $row['destinataire_id']);

            $messages[] = new MessagePrive(
                (int) $row['id'],
                $expediteur,
                $destinataire,
                $row['contenu'],
                new \DateTime($row['date_envoi']),
                false,
                (bool)$row['confidentiel'],
                $row['type']
            );
        }

        return $messages;
    }

    /**
     * Messages privés envoyés par un utilisateur.
     *
     * @return MessagePrive[]
     */
    public function trouverMessagesEnvoyes(int $idExpediteur): array
    {
        $sql = "SELECT *
                FROM messages
                WHERE expediteur_id = :id_expediteur
                  AND type = 'prive'
                ORDER BY date_envoi DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_expediteur' => $idExpediteur]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $messages = [];
        foreach ($rows as $row) {
            $expediteur   = $this->utilisateurRepository->trouverParId((int) $row['expediteur_id']);
            $destinataire = $this->utilisateurRepository->trouverParId((int) $row['destinataire_id']);

            $messages[] = new MessagePrive(
                (int) $row['id'],
                $expediteur,
                $destinataire,
                $row['contenu'],
                new \DateTime($row['date_envoi']),
                false,
                (bool)$row['confidentiel'],
                $row['type']
            );
        }

        return $messages;
    }

    public function trouverMessagesPublics(): array
{
    $sql = "SELECT m.*, 
                   u1.id   AS expediteur_id, 
                   u1.nom  AS expediteur_nom,
                   u1.prenom AS expediteur_prenom,
                   u2.id   AS destinataire_id,
                   u2.nom  AS destinataire_nom,
                   u2.prenom AS destinataire_prenom
            FROM messages m
            JOIN utilisateurs u1 ON m.expediteur_id = u1.id
            JOIN utilisateurs u2 ON m.destinataire_id = u2.id
            WHERE m.type = 'public'
            ORDER BY m.date_envoi DESC";

    $stmt = $this->pdo->query($sql);
    $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    $messages = [];
    foreach ($rows as $row) {
        // Ici on peut simplement retourner les lignes brutes pour l'affichage du mur
        $messages[] = $row;
    }

    return $messages;
}



}