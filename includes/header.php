<?php
// includes/header.php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

$user = currentUser();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Carros</title>
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/assets/css/style.css">
</head>
<body>
<header class="main-header">
    <div class="header-content">
        <div class="brand">
            <div class="brand-logo">🚗</div>
            <div class="brand-name">Sistema de Carros</div>
        </div>
        <nav class="menu">
            <a href="<?php echo e(BASE_URL); ?>/index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'ativo' : ''; ?>">Início</a>
            <a href="<?php echo e(BASE_URL); ?>/carros/list.php" class="<?php echo (strpos($_SERVER['PHP_SELF'], 'carros') !== false) ? 'ativo' : ''; ?>">Carros</a>
        </nav>
        <div class="header-actions">
            <?php if ($user): ?>
                <span style="margin-right:10px;">Olá, <?php echo e($user['nome']); ?></span>
                <a href="<?php echo e(BASE_URL); ?>/logout.php" class="logout-btn">Sair</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="site-main">
    <div class="container">
        <?php if ($msg = get_flash('success')): ?>
            <div class="alert success"><?php echo e($msg); ?></div>
        <?php endif; ?>
        <?php if ($msg = get_flash('error')): ?>
            <div class="alert error"><?php echo e($msg); ?></div>
        <?php endif; ?>
