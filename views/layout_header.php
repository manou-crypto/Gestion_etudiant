<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Gestion Étudiants') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            GestionSco
        </div>
        <ul class="sidebar-menu">
            <?php $role = $_SESSION['user_role'] ?? ''; ?>
            
            <?php if ($role === 'SUPER_ADMIN'): ?>
                <li><a href="index.php?action=dashboard_super_admin" class="<?= $action === 'dashboard_super_admin' ? 'active' : '' ?>">Super Admin</a></li>
            <?php endif; ?>
            
            <?php if ($role === 'RESPONSABLE'): ?>
                <li><a href="index.php?action=dashboard_responsable" class="<?= $action === 'dashboard_responsable' ? 'active' : '' ?>">Tableau de Bord</a></li>
                <li><a href="index.php?action=manage_profs" class="<?= $action === 'manage_profs' ? 'active' : '' ?>">Professeurs</a></li>
                <li><a href="index.php?action=manage_etudiants" class="<?= $action === 'manage_etudiants' ? 'active' : '' ?>">Étudiants</a></li>
                <li><a href="index.php?action=manage_cours" class="<?= $action === 'manage_cours' ? 'active' : '' ?>">Cours</a></li>
            <?php endif; ?>
            
            <?php if ($role === 'PROFESSEUR'): ?>
                <li><a href="index.php?action=dashboard_professeur" class="<?= in_array($action, ['dashboard_professeur', 'grade_cours']) ? 'active' : '' ?>">Mes Cours</a></li>
            <?php endif; ?>
            
            <?php if ($role === 'ETUDIANT'): ?>
                <li><a href="index.php?action=dashboard_etudiant" class="<?= $action === 'dashboard_etudiant' ? 'active' : '' ?>">Mes Notes</a></li>
            <?php endif; ?>
        </ul>
        <div class="sidebar-footer">
            <a href="index.php?action=logout" class="btn btn-danger btn-sm" style="width:100%;text-align:center;">Déconnexion</a>
        </div>
    </aside>
    
    <main class="main-content">
        <header class="top-bar">
            <div class="user-profile">
                Connecté : <strong><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></strong> <span style="background:var(--primary);color:#fff;padding:2px 8px;border-radius:12px;font-size:12px;margin-left:8px;"><?= htmlspecialchars($role) ?></span>
            </div>
        </header>
        <div class="content-body">
