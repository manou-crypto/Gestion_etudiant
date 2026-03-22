<?php 
$page_title = "Dashboard Responsable";
require 'layout_header.php'; 

// Fetch basic stats
$profs_count = $pdo->query("SELECT COUNT(*) FROM professeur")->fetchColumn();
$etudiants_count = $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn();
$cours_count = $pdo->query("SELECT COUNT(*) FROM cours")->fetchColumn();
?>

<h1 class="page-title">Espace Responsable Pédagogique</h1>

<div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="flex: 1; text-align: center; border-bottom: 4px solid var(--primary);">
        <h2 style="font-size: 2.5rem; color: var(--text-dark); margin-bottom: 0.5rem;"><?= $profs_count ?></h2>
        <p style="color: var(--text-light); font-weight: 500;">Professeurs</p>
    </div>
    <div class="card" style="flex: 1; text-align: center; border-bottom: 4px solid var(--success);">
        <h2 style="font-size: 2.5rem; color: var(--text-dark); margin-bottom: 0.5rem;"><?= $etudiants_count ?></h2>
        <p style="color: var(--text-light); font-weight: 500;">Étudiants</p>
    </div>
    <div class="card" style="flex: 1; text-align: center; border-bottom: 4px solid #F59E0B;">
        <h2 style="font-size: 2.5rem; color: var(--text-dark); margin-bottom: 0.5rem;"><?= $cours_count ?></h2>
        <p style="color: var(--text-light); font-weight: 500;">Cours Créés</p>
    </div>
</div>

<div class="card">
    <h3>Bienvenue sur votre espace de gestion</h3>
    <p style="margin-top: 1rem; line-height: 1.6;">
        En tant que Responsable Pédagogique, votre rôle est de coordonner la vie académique. 
        Utilisez le menu latéral pour :
    </p>
    <ul style="margin-top: 1rem; margin-left: 2rem; line-height: 1.6;">
        <li>Ajouter ou modifier des professeurs du corps enseignant.</li>
        <li>Inscrire de nouveaux étudiants dans la base.</li>
        <li>Créer des cours et attribuer un professeur à chaque cours.</li>
    </ul>
</div>

<?php require 'layout_footer.php'; ?>
