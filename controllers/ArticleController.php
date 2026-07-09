<?php
require_once __DIR__ . '/../models/ArticleModel.php';
require_once __DIR__ . '/../models/CategorieModel.php';

class ArticleController
{
    public function show(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        $categorieModel = new CategorieModel();
        $articleModel   = new ArticleModel();

        $categories = $categorieModel->getAll();
        $article    = $articleModel->getById($id);

        require __DIR__ . '/../views/article.php';
    }
}