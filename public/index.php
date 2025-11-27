<?php
// public/index.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$user = currentUser();

require_once __DIR__ . '/../includes/header.php';
?>

<h1 class="page-title">Dashboard</h1>
<p class="page-subtitle">Olá, <?php echo e($user['nome']); ?>! Gerencie os carros cadastrados no sistema.</p>

<div class="painel">
    <div class="botoes-painel">
        <a href="<?php echo e(BASE_URL); ?>/carros/list.php" class="botao">Ver lista de carros</a>
        <a href="<?php echo e(BASE_URL); ?>/carros/create.php" class="botao">Cadastrar novo carro</a>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
