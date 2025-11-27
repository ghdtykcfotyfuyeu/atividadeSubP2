<?php
// includes/config.php
// Configurações globais + sessão

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Caminho raiz do projeto (pasta atividadeSubP2)
define('BASE_PATH', realpath(__DIR__ . '/..'));

// URL base do sistema (ajuste se seu caminho for diferente)
define('BASE_URL', '');


// Charset padrão
mb_internal_encoding('UTF-8');

// Exibir erros em ambiente de desenvolvimento (opcional)
// Em produção, desative display_errors
error_reporting(E_ALL);
ini_set('display_errors', 1);
