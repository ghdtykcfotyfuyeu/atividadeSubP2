<?php
// public/register.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$nome  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formName = 'register';
    $token = post('csrf_token');

    if (!csrf_verify($formName, $token)) {
        $errors[] = 'Token CSRF inválido. Atualize a página e tente novamente.';
    }

    $nome              = post('nome');
    $email             = post('email');
    $senha             = post('senha');
    $confirmar_senha   = post('confirmar_senha');

    if ($nome === '') {
        $errors[] = 'Nome é obrigatório.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'E-mail inválido.';
    }

    if ($senha === '' || strlen($senha) < 6) {
        $errors[] = 'A senha deve ter pelo menos 6 caracteres.';
    }

    if ($senha !== $confirmar_senha) {
        $errors[] = 'As senhas não coincidem.';
    }

    if (empty($errors)) {
        // verifica se email já existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $errors[] = 'Já existe um usuário com este e-mail.';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (nome, email, senha_hash, created_at)
                    VALUES (:nome, :email, :senha_hash, CURRENT_TIMESTAMP)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'       => $nome,
                ':email'      => $email,
                ':senha_hash' => $hash
            ]);

            set_flash('success', 'Cadastro realizado! Agora você pode fazer login.');
            redirect('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Registro - Sistema de Carros</title>
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/assets/css/style.css">
</head>
<body class="register-page">
    <div class="register-container">
        <h1 class="register-title">Criar conta</h1>
        <p class="register-subtitle">Preencha seus dados para começar</p>

        <?php if ($errors): ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="form-register">
            <?php echo csrf_input('register'); ?>

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" placeholder="Seu nome completo" value="<?php echo e($nome); ?>" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="Seu melhor e-mail" value="<?php echo e($email); ?>" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>

            <label for="confirmar_senha">Confirmar senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required>

            <button type="submit">Registrar</button>
        </form>

        <a href="<?php echo e(BASE_URL); ?>/login.php" class="login-link">Já tem conta? Faça login</a>
    </div>
</body>
</html>
