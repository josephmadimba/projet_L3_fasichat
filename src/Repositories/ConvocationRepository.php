<?php
namespace Repositories;

use Core\Database;
use PDO;
use Entities\Convocation;

class ConvocationRepository
{
    private PDO $pdo;
    private UtilisateurRepository $utilisateurRepository;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
        $this->utilisateurRepository = new UtilisateurRepository();
    }

    /**
     * Sauvegarde une convocation en base.
     */
    public function sauvegarder(Convocation $convocation): void
    {
        $sql = "INSERT INTO convocations 
                (expediteur_id, objet, date_reunion, lieu, message, date_envoi)
                VALUES (:expediteur_id, :objet, :date_reunion, :lieu, :message, :date_envoi)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':expediteur_id' => $convocation->getExpediteur()->getId(),
            ':objet'         => $convocation->getObjet(),
            ':date_reunion'  => $convocation->getDateReunion()->format('Y-m-d H:i:s'),
            ':lieu'          => $convocation->getLieu(),
            ':message'       => $convocation->getMessage(),
            ':date_envoi'    => $convocation->getDateEnvoi()->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Retourne toutes les convocations envoyées par un expéditeur donné (doyen/vice_doyen).
     *
     * @return Convocation[]
     */
    public function trouverParExpediteur(int $idExpediteur): array
    {
        $sql = "SELECT *
                FROM convocations
                WHERE expediteur_id = :id_expediteur
                ORDER BY date_envoi DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_expediteur' => $idExpediteur]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $expediteur = $this->utilisateurRepository->trouverParId($idExpediteur);

        $convocations = [];
        foreach ($rows as $row) {
            $convocations[] = new Convocation(
                (int)$row['id'],
                $expediteur,
                $row['objet'],
                new \DateTime($row['date_reunion']),
                $row['lieu'],
                $row['message'],
                new \DateTime($row['date_envoi'])
            );
        }

        return $convocations;
    }
}