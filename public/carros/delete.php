<?php
// public/carros/delete.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();

$id = get('id');
if (!ctype_digit((string)$id)) {
    set_flash('error', 'ID inválido.');
    redirect('carros/list.php');
}

// Carrega carro
$stmt = $pdo->prepare("SELECT * FROM carros WHERE id = :id");
$stmt->execute([':id' => $id]);
$carro = $stmt->fetch();

if (!$carro) {
    set_flash('error', 'Carro não encontrado.');
    redirect('carros/list.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formName = 'car_delete_' . $id;
    $token = post('csrf_token');

    if (!csrf_verify($formName, $token)) {
        $errors[] = 'Token CSRF inválido. Atualize a página e tente novamente.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("DELETE FROM carros WHERE id = :id");
        $stmt->execute([':id' => $id]);

        set_flash('success', 'Carro excluído com sucesso!');
        redirect('carros/list.php');
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="page-title">Excluir carro</h1>
<p class="page-subtitle">Confirme se deseja excluir este veículo.</p>

<div class="painel">
    <?php if ($errors): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <ul style="color:#fff; margin-bottom:20px;">
        <li><strong>Modelo:</strong> <?php echo e($carro['modelo']); ?></li>
        <li><strong>Marca:</strong> <?php echo e($carro['marca']); ?></li>
        <li><strong>Ano:</strong> <?php echo e($carro['ano']); ?></li>
        <li><strong>Cor:</strong> <?php echo e($carro['cor']); ?></li>
    </ul>

    <form method="post">
        <?php echo csrf_input('car_delete_' . $id); ?>

        <button type="submit" class="botao-pequeno vermelho">Confirmar exclusão</button>
        <a href="<?php echo e(BASE_URL); ?>/carros/list.php" class="botao-pequeno azul">Cancelar</a>
    </form>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
