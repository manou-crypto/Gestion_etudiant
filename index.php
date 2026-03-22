<?php
// index.php : Contrôleur Frontal
require_once 'includes/config.php';
require_once 'includes/functions.php';

$action = $_GET['action'] ?? 'login';
$public_actions = ['login', 'login_submit'];

if (!is_logged_in() && !in_array($action, $public_actions)) {
    header("Location: index.php?action=login");
    exit;
}

switch ($action) {
    case 'login':
        if (is_logged_in()) redirect_to_dashboard($_SESSION['user_role']);
        require 'views/login.php';
        break;
        
    case 'login_submit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['fk_prof'] = $user['fk_prof'];
                $_SESSION['fk_etudiant'] = $user['fk_etudiant'];
                redirect_to_dashboard($user['role']);
            } else {
                header("Location: index.php?action=login&error=invalid_credentials");
                exit;
            }
        }
        break;
        
    case 'logout':
        session_destroy();
        header("Location: index.php?action=login");
        exit;
        
    // ---- SUPER ADMIN ----
    case 'dashboard_super_admin':
        require_role('SUPER_ADMIN');
        require 'views/dashboard_super_admin.php';
        break;
    case 'add_responsable':
        require_role('SUPER_ADMIN');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($email && $password) {
                try {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO utilisateur (email, password_hash, role) VALUES (?, ?, 'RESPONSABLE')");
                    $stmt->execute([$email, $hash]);
                    header("Location: index.php?action=dashboard_super_admin&success=1");
                } catch (Exception $e) {
                    header("Location: index.php?action=dashboard_super_admin&error=1");
                }
            }
        }
        break;
        
    // ---- RESPONSABLE ----
    case 'dashboard_responsable':
        require_role('RESPONSABLE');
        require 'views/dashboard_responsable.php';
        break;
    case 'manage_profs':
        require_role('RESPONSABLE');
        require 'views/manage_profs.php';
        break;
    case 'manage_etudiants':
        require_role('RESPONSABLE');
        require 'views/manage_etudiants.php';
        break;
    case 'manage_cours':
        require_role('RESPONSABLE');
        require 'views/manage_cours.php';
        break;
        
    // ---- PROFESSEUR ----
    case 'dashboard_professeur':
        require_role('PROFESSEUR');
        require 'views/dashboard_professeur.php';
        break;
    case 'grade_cours':
        require_role('PROFESSEUR');
        require 'views/grade_cours.php';
        break;
        
    // ---- ETUDIANT ----
    case 'dashboard_etudiant':
        require_role('ETUDIANT');
        require 'views/dashboard_etudiant.php';
        break;

    case '403':
        require 'views/403.php';
        break;

    default:
        echo "404 Not Found - Action introuvable.";
        break;
}

function redirect_to_dashboard($role) {
    switch ($role) {
        case 'SUPER_ADMIN': header("Location: index.php?action=dashboard_super_admin"); break;
        case 'RESPONSABLE': header("Location: index.php?action=dashboard_responsable"); break;
        case 'PROFESSEUR': header("Location: index.php?action=dashboard_professeur"); break;
        case 'ETUDIANT': header("Location: index.php?action=dashboard_etudiant"); break;
        default: header("Location: index.php?action=login"); break;
    }
    exit;
}
?>
