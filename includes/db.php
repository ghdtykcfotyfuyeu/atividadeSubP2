<?php
// includes/db.php
require_once __DIR__ . '/config.php';

$dbPath = BASE_PATH . '/data/database.sqlite';

try {
    // Se o arquivo não existir, cria diretório e banco
    if (!file_exists($dbPath)) {
        if (!is_dir(dirname($dbPath))) {
            mkdir(dirname($dbPath), 0777, true);
        }

        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Cria tabelas (users e carros)
        $schema = "
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                senha_hash TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS carros (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                modelo TEXT NOT NULL,
                marca TEXT NOT NULL,
                ano INTEGER NOT NULL,
                cor TEXT NOT NULL,
                preco REAL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP,
                updated_at TEXT
            );
        ";

        $pdo->exec($schema);
    } else {
        // Se já existir, só conecta
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
} catch (PDOException $e) {
    // Em produção não exponha detalhes
    die('Erro ao conectar ao banco de dados.');
}
