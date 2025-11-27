<?php
// public/carros/list.php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireLogin();

$stmt = $pdo->query("SELECT id, modelo, marca, ano, cor FROM carros ORDER BY id DESC");
$carros = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="page-title">Carros cadastrados</h1>
<p class="page-subtitle">Veja, edite ou exclua os veículos registrados.</p>

<div class="painel">
    <p style="text-align:right; margin-bottom:15px;">
        <a href="<?php echo e(BASE_URL); ?>/carros/create.php" class="botao">+ Novo carro</a>
    </p>

    <?php if (empty($carros)): ?>
        <p>Nenhum carro cadastrado ainda.</p>
    <?php else: ?>
        <table class="table" style="width:100%; border-collapse:collapse; color:#fff;">
            <thead>
                <tr>
                    <th style="border-bottom:1px solid #555; padding:8px;">ID</th>
                    <th style="border-bottom:1px solid #555; padding:8px;">Modelo</th>
                    <th style="border-bottom:1px solid #555; padding:8px;">Marca</th>
                    <th style="border-bottom:1px solid #555; padding:8px;">Ano</th>
                    <th style="border-bottom:1px solid #555; padding:8px;">Cor</th>
                    <th style="border-bottom:1px solid #555; padding:8px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($carros as $c): ?>
                    <tr>
                        <td style="padding:6px 8px;"><?php echo e($c['id']); ?></td>
                        <td style="padding:6px 8px;"><?php echo e($c['modelo']); ?></td>
                        <td style="padding:6px 8px;"><?php echo e($c['marca']); ?></td>
                        <td style="padding:6px 8px;"><?php echo e($c['ano']); ?></td>
                        <td style="padding:6px 8px;"><?php echo e($c['cor']); ?></td>
                        <td style="padding:6px 8px;">
                            <a href="<?php echo e(BASE_URL); ?>/carros/edit.php?id=<?php echo e($c['id']); ?>" class="botao-pequeno azul">Editar</a>
                            <a href="<?php echo e(BASE_URL); ?>/carros/delete.php?id=<?php echo e($c['id']); ?>" class="botao-pequeno vermelho">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
