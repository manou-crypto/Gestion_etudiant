<?php
// init_db.php - Script pour initialiser la base de données et créer l'admin par défaut
require_once __DIR__ . '/includes/config.php';

$sql = "
CREATE TABLE IF NOT EXISTS etudiant (
    id_etudiant INTEGER PRIMARY KEY AUTOINCREMENT,
    matricule TEXT NOT NULL UNIQUE,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS professeur (
    id_prof INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS cours (
    id_cours INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    coefficient INTEGER NOT NULL,
    fk_prof INTEGER,
    FOREIGN KEY (fk_prof) REFERENCES professeur(id_prof) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS note (
    id_note INTEGER PRIMARY KEY AUTOINCREMENT,
    valeur REAL NOT NULL,
    fk_etudiant INTEGER,
    fk_cours INTEGER,
    FOREIGN KEY (fk_etudiant) REFERENCES etudiant(id_etudiant) ON DELETE CASCADE,
    FOREIGN KEY (fk_cours) REFERENCES cours(id_cours) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS utilisateur (
    id_user INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL,
    fk_prof INTEGER DEFAULT NULL,
    fk_etudiant INTEGER DEFAULT NULL,
    FOREIGN KEY (fk_prof) REFERENCES professeur(id_prof) ON DELETE CASCADE,
    FOREIGN KEY (fk_etudiant) REFERENCES etudiant(id_etudiant) ON DELETE CASCADE
);
";

try {
    // Exécution du schéma principal
    $pdo->exec($sql);
    echo "L'architecture de la base de données a été créée avec succès.<br>\n";
    
    // Vérifier si un Super Admin existe et le créer le cas échéant
    $stmt = $pdo->query("SELECT COUNT(*) FROM utilisateur WHERE role = 'SUPER_ADMIN'");
    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO utilisateur (email, password_hash, role) VALUES (?, ?, ?)");
        $insert->execute(['admin@system.com', $hash, 'SUPER_ADMIN']);
        echo "Le compte Super Administrateur a été créé. <br>\nEmail: admin@system.com <br>\nMot de passe: admin123<br>\n";
    } else {
        echo "Le compte Super Administrateur existe déjà.<br>\n";
    }
} catch (PDOException $e) {
    echo "Erreur lors de l'initialisation : " . $e->getMessage();
}
?>
