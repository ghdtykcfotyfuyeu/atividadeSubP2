<?php
// Inclui a conexão com o banco de dados
require_once __DIR__ . '/../includes/db.php';

// Inclui a autenticação para garantir que o usuário está logado
require_once __DIR__ . '/../includes/auth.php';

// Define o título da página, que pode ser usado no header
$title = "Painel Principal";

// Inclui o cabeçalho comum da aplicação (HTML inicial, menu, CSS)
include __DIR__ . '/../includes/header.php';
?>

<!-- Painel principal do sistema -->
<div class="painel">
    <!-- Saudação personalizada mostrando o nome do usuário logado -->
    <h1 class="page-title">✨ Bem-vindo(a), <?= htmlspecialchars($_SESSION['user_nome']); ?>!</h1>
    <p class="page-subtitle">Escolha o que deseja gerenciar abaixo:</p>

    <!-- Botões de navegação para as seções principais -->
    <div class="botoes-painel">
        <!-- Botão para gerenciar carros -->
        <a class="botao" href="carros_list.php">🚗 Gerenciar Carros</a>
        <!-- Botão para gerenciar usuários -->
        <a class="botao secundario" href="usuarios_list.php">👤 Gerenciar Usuários</a>
    </div>

    <!-- Botão de logout, centralizado -->
    <div style="text-align:center;margin-top:24px;">
        <a class="logout" href="logout.php">Sair do sistema</a>
    </div>
</div>

<?php 
// Inclui o rodapé comum da aplicação (fechamento de tags, scripts JS)
include __DIR__ . '/../includes/footer.php'; 
?>
