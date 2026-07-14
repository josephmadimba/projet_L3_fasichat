<?php
namespace Repositories;

use Core\Database;
use PDO;
use Entities\Utilisateur;

class UtilisateurRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function trouverParId(int $id): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateurs WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new Utilisateur(
            (int) $row['id'],
            $row['nom'],
            $row['prenom'],
            $row['email'],
            $row['role'],
            $row['mot_de_passe']   // 6e argument : le hash
        );
    }

    /**
     * @param string[] $roles
     * @return Utilisateur[]
     */
    public function trouverParRoles(array $roles): array
    {
        if (empty($roles)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($roles), '?'));

        $sql = "SELECT * FROM utilisateurs WHERE role IN ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($roles);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $utilisateurs = [];
        foreach ($rows as $row) {
            $utilisateurs[] = new Utilisateur(
                (int) $row['id'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['role'],
                $row['mot_de_passe']   // 6e argument
            );
        }

        return $utilisateurs;
    }

    public function trouverParEmail(string $email): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateurs WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new Utilisateur(
            (int) $row['id'],
            $row['nom'],
            $row['prenom'],
            $row['email'],
            $row['role'],
            $row['mot_de_passe']   // 6e argument
        );
    }

    public function trouverTous(): array
    {
        $sql = "SELECT * FROM utilisateurs ORDER BY nom, prenom";
        $stmt = $this->pdo->query($sql);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $utilisateurs = [];
        foreach ($rows as $row) {
            $utilisateurs[] = new Utilisateur(
                (int) $row['id'],
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['role'],
                $row['mot_de_passe']   // 6e argument
            );
        }

        return $utilisateurs;
    }

    public function creerUtilisateur(
        string $nom,
        string $prenom,
        string $email,
        string $motDePasseClair,
        string $role,
        ?int $promotionId = null,
        ?string $departement = null
    ): void {
        $hash = password_hash($motDePasseClair, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, promotion_id, departement)
                VALUES (:nom, :prenom, :email, :mot_de_passe, :role, :promotion_id, :departement)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nom'          => $nom,
            'prenom'       => $prenom,
            'email'        => $email,
            'mot_de_passe' => $hash,
            'role'         => $role,
            'promotion_id' => $promotionId,
            'departement'  => $departement,
        ]);
    }
}