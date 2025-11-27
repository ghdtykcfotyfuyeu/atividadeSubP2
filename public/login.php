<?php
// public/login.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$emailOrNome = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formName = 'login';
    $token = post('csrf_token');

    if (!csrf_verify($formName, $token)) {
        $errors[] = 'Token CSRF inválido. Atualize a página e tente novamente.';
    }

    $emailOrNome = post('login');
    $senha       = post('senha');

    if ($emailOrNome === '' || $senha === '') {
        $errors[] = 'Preencha login e senha.';
    }

    if (empty($errors)) {
        // aceita login por email OU nome
        $sql = "SELECT id, nome, email, senha_hash FROM users 
                WHERE email = :login OR nome = :login
                LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':login' => $emailOrNome]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha_hash'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_nome']  = $user['nome'];
            $_SESSION['user_email'] = $user['email'];

            set_flash('success', 'Login realizado com sucesso!');
            redirect('index.php');
        } else {
            $errors[] = 'Credenciais inválidas.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Carros</title>
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h1 class="login-title">Bem-vindo</h1>
        <p class="login-subtitle">Entre para gerenciar seus carros</p>

        <?php if ($msg = get_flash('success')): ?>
            <div class="alert success"><?php echo e($msg); ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="form-login">
            <?php echo csrf_input('login'); ?>

            <label for="login">E-mail ou Nome</label>
            <input type="text" id="login" name="login" placeholder="Seu e-mail ou nome" value="<?php echo e($emailOrNome); ?>" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Sua senha" required>

            <button type="submit">Entrar</button>
        </form>

        <a href="<?php echo e(BASE_URL); ?>/register.php" class="register-link">Ainda não tem conta? Registre-se</a>
    </div>
</body>
</html>
