<?php
// public/carros/edit.php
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
$modelo = $carro['modelo'];
$marca  = $carro['marca'];
$ano    = $carro['ano'];
$cor    = $carro['cor'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formName = 'car_edit_' . $id;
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
        $sql = "UPDATE carros 
                SET modelo = :modelo, marca = :marca, ano = :ano, cor = :cor, updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':modelo' => $modelo,
            ':marca'  => $marca,
            ':ano'    => (int)$ano,
            ':cor'    => $cor,
            ':id'     => $id,
        ]);

        set_flash('success', 'Carro atualizado com sucesso!');
        redirect('carros/list.php');
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="page-title">Editar carro</h1>
<p class="page-subtitle">Atualize as informações do veículo.</p>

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
        <?php echo csrf_input('car_edit_' . $id); ?>

        <div class="form-group">
            <label for="modelo">Modelo</label>
            <input type="text" id="modelo" name="modelo" value="<?php echo e($modelo); ?>" required>
        </div>

        <div class="form-group">
            <label for="marca">Marca</label>
            <input type="text" id="marca" name="marca" value="<?php echo e($marca); ?>" required>
        </div>

        <div class="form-group">
            <label for="ano">Ano</label>
            <input type="number" id="ano" name="ano" value="<?php echo e($ano); ?>" required>
        </div>

        <div class="form-group">
            <label for="cor">Cor</label>
            <input type="text" id="cor" name="cor" value="<?php echo e($cor); ?>" required>
        </div>

        <button type="submit">Salvar alterações</button>
        <a href="<?php echo e(BASE_URL); ?>/carros/list.php" class="botao" style="margin-left:10px;">Cancelar</a>
    </form>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
