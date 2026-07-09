<?php
require_once __DIR__ . '/../config/Database.php';

class CategorieModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Récupère toutes les catégories, triées par libellé.
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT id, libelle FROM Categorie ORDER BY libelle");
        return $stmt->fetchAll();
    }
}