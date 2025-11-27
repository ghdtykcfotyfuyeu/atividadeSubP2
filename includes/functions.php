<?php
// includes/functions.php

/**
 * Escape seguro (contra XSS)
 */
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Lê POST com trim
 */
function post($key, $default = null) {
    return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default;
}

/**
 * Lê GET com trim
 */
function get($key, $default = null) {
    return isset($_GET[$key]) ? trim((string)$_GET[$key]) : $default;
}

/**
 * Redireciona para uma rota dentro de /public
 */
function redirect($path) {
    // se já vier com http, usa direto
    if (preg_match('#^https?://#', $path)) {
        header('Location: ' . $path);
        exit;
    }

    $url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    header('Location: ' . $url);
    exit;
}

/**
 * CSRF: gera token por formulário
 */
function csrf_token($form = 'default') {
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = [];
    }

    if (empty($_SESSION['csrf'][$form])) {
        $_SESSION['csrf'][$form] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'][$form];
}

/**
 * CSRF: verifica token
 */
function csrf_verify($form, $token) {
    if (!isset($_SESSION['csrf'][$form]) || !$token) {
        return false;
    }

    $ok = hash_equals($_SESSION['csrf'][$form], $token);

    if ($ok) {
        unset($_SESSION['csrf'][$form]); // token de uso único
    }

    return $ok;
}

/**
 * Campo hidden com token CSRF
 */
function csrf_input($form = 'default') {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token($form)) . '">';
}

/**
 * Valida ano de carro
 */
function validate_year($year) {
    if (!is_numeric($year)) return false;
    $year = (int)$year;
    $current = (int)date('Y') + 1;
    return $year >= 1900 && $year <= $current;
}

/**
 * Flash messages simples
 */
function set_flash($key, $msg) {
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][$key] = $msg;
}

function get_flash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $m = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    return null;
}
