<?php
// includes/auth.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

/**
 * Garante que o usuário esteja logado
 */
function requireLogin() {
    if (empty($_SESSION['user_id'])) {
        set_flash('error', 'Você precisa estar logado para acessar esta página.');
        redirect('login.php');
    }
}

/**
 * Retorna dados básicos do usuário logado
 */
function currentUser() {
    if (empty($_SESSION['user_id'])) return null;
    return [
        'id'   => $_SESSION['user_id'],
        'nome' => $_SESSION['user_nome'] ?? null,
        'email'=> $_SESSION['user_email'] ?? null,
    ];
}
