<?php
/**
 * Connexion à la base de données mglsi_news
 * Utilise PDO avec des requêtes préparées pour éviter les injections SQL.
 */

$host   = 'localhost';
$dbname = 'mglsi_news';
$user   = 'mglsi_user';
$pass   = 'passer';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}