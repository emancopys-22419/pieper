<?php
// Zentrale Auth für das Pieper-Dashboard.
// Gated via Session-Flag. Passwort unten anpassen.

if (session_status() === PHP_SESSION_NONE) {
    session_name('pieper_admin');
    session_start();
}

const ADMIN_USER = 'pieper';
const ADMIN_PASS = 'Pieper2026Admin!';

function is_logged_in(): bool {
    return !empty($_SESSION['pieper_admin_ok']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function do_logout(): void {
    $_SESSION = [];
    session_destroy();
}
