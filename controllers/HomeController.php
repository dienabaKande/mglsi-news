<?php
require_once __DIR__ . '/../models/ArticleModel.php';
require_once __DIR__ . '/../models/CategorieModel.php';

class HomeController
{
    public function index(): void
    {
        $categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

        $categorieModel = new CategorieModel();
        $articleModel   = new ArticleModel();

        $categories = $categorieModel->getAll();
        $articles   = $articleModel->getAll($categorieId);

        // Données transmises à la vue
        require __DIR__ . '/../views/home.php';
    }
}