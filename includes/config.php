<?php
// includes/config.php
session_start();

// Définition de la racine du projet
define('BASE_PATH', realpath(__DIR__ . '/..'));

// Configuration de la base de données SQLite (ne requiert pas d'installation de serveur de BDD)
// Ce sera très simple de changer vers MySQL si nécessaire en modifiant le $dsn
$db_file = BASE_PATH . '/database/database.sqlite';

// S'assurer que le dossier database existe
if (!is_dir(BASE_PATH . '/database')) {
    mkdir(BASE_PATH . '/database', 0777, true);
}

$dsn = "sqlite:" . $db_file;

try {
    $pdo = new PDO($dsn);
    // Activer les exceptions pour les erreurs SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Activer l'accès aux clés étrangères dans SQLite
    $pdo->exec("PRAGMA foreign_keys = ON;");
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
