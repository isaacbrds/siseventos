<?php
// config/database.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // usuário padrão do MAMP
define('DB_PASS', '');       // senha padrão do MAMP
define('DB_NAME', 'sistema_eventos');
define('DB_PORT', '3306');       // porta padrão do MAMP

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );
} catch (PDOException $e) {
    die("❌ Erro na conexão: " . $e->getMessage());
}