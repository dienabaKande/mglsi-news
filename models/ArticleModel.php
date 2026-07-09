<?php
require_once __DIR__ . '/../config/Database.php';

class ArticleModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * Récupère les actualités, éventuellement filtrées par catégorie.
     */
    public function getAll(int $categorieId = 0): array
    {
        if ($categorieId > 0) {
            $stmt = $this->pdo->prepare(
                "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorieLibelle
                 FROM Article a
                 JOIN Categorie c ON a.categorie = c.id
                 WHERE a.categorie = :categorieId
                 ORDER BY a.dateCreation DESC"
            );
            $stmt->execute(['categorieId' => $categorieId]);
        } else {
            $stmt = $this->pdo->query(
                "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorieLibelle
                 FROM Article a
                 JOIN Categorie c ON a.categorie = c.id
                 ORDER BY a.dateCreation DESC"
            );
        }

        return $stmt->fetchAll();
    }

    /**
     * Récupère un article par son id, avec le libellé de sa catégorie.
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.titre, a.contenu, a.dateCreation, a.dateModification, c.libelle AS categorieLibelle
             FROM Article a
             JOIN Categorie c ON a.categorie = c.id
             WHERE a.id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}