<?php
// includes/functions.php

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function has_role($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: index.php?action=login");
        exit;
    }
}

function require_role($role) {
    require_login();
    if (!has_role($role)) {
        header("Location: index.php?action=403");
        exit;
    }
}

function escape_html($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
?>
