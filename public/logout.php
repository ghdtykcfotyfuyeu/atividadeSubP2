<?php
// public/logout.php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

session_unset();
session_destroy();

// recria sessão só para usar flash
session_start();
set_flash('success', 'Você saiu do sistema.');

redirect('login.php');
