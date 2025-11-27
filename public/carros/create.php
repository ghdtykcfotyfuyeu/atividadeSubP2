<?php
// public/carros/create.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();

$errors = [];
$modelo = '';
$marca  = '';
$ano    = '';
$cor    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formName = 'car_create';
    $token = post('csrf_token');

    if (!csrf_verify($formName, $token)) {
        $errors[] = 'Token CSRF inválido. Atualize a página e tente novamente.';
    }

    $modelo = post('modelo');
    $marca  = post('marca');
    $ano    = post('ano');
    $cor    = post('cor');

    if ($modelo === '') $errors[] = 'Modelo é obrigatório.';
    if ($marca === '')  $errors[] = 'Marca é obrigatória.';
    if (!validate_year($ano)) $errors[] = 'Ano inválido.';
    if ($cor === '')    $errors[] = 'Cor é obrigatória.';

    if (empty($errors)) {
        $sql = "INSERT INTO carros (modelo, marca, ano, cor, created_at) 
                VALUES (:modelo, :marca, :ano, :cor, CURRENT_TIMESTAMP)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':modelo' => $modelo,
            ':marca'  => $marca,
            ':ano'    => (int)$ano,
            ':cor'    => $cor,
        ]);

        set_flash('success', 'Carro cadastrado com sucesso!');
        redirect('carros/list.php');
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="page-title">Novo carro</h1>
<p class="page-subtitle">Preencha os dados do veículo.</p>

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

    <form method="post">
        <?php echo csrf_input('car_create'); ?>

        <div class="form-group">
            <label for="modelo">Modelo</label>
            <input type="text" id="modelo" name="modelo" value="<?php echo e($modelo); ?>" required placeholder="Ex: Corolla">
        </div>

        <div class="form-group">
            <label for="marca">Marca</label>
            <input type="text" id="marca" name="marca" value="<?php echo e($marca); ?>" required placeholder="Ex: Toyota">
        </div>

        <div class="form-group">
            <label for="ano">Ano</label>
            <input type="number" id="ano" name="ano" value="<?php echo e($ano); ?>" required placeholder="Ex: 2020">
        </div>

        <div class="form-group">
            <label for="cor">Cor</label>
            <input type="text" id="cor" name="cor" value="<?php echo e($cor); ?>" required placeholder="Ex: Preto">
        </div>

        <button type="submit">Salvar</button>
        <a href="<?php echo e(BASE_URL); ?>/carros/list.php" class="botao" style="margin-left:10px;">Cancelar</a>
    </form>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
