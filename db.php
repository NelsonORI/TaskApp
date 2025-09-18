<?php
require_once "conf.php";

try {
    $dsn = "{$conf['db_type']}:host={$conf['db_host']};port={$conf['db_port']};dbname={$conf['db_name']}";
    $pdo = new PDO($dsn, $conf['db_user'], $conf['db_pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
