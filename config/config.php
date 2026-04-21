<?php
// config/config.php

define('BASE_URL', '/template/');

/*
|--------------------------------------------------------------------------
| DATABASE SWITCH
|--------------------------------------------------------------------------
| Change ONLY this line:
| 'mysql'  = use MySQL
| 'sqlite' = use SQLite
*/
define('DB_DRIVER', 'sqlite');   // mysql OR sqlite

/*
|--------------------------------------------------------------------------
| MYSQL CONFIG
|--------------------------------------------------------------------------
*/
$mysqlConfig = [
    'host' => 'localhost',
    'port' => '3307',
    'dbname' => 'testdata',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
];

/*
|--------------------------------------------------------------------------
| SQLITE CONFIG
|--------------------------------------------------------------------------
| Keep database file inside /database folder
*/
$sqliteConfig = [
    'path' => __DIR__ . '/../database/app.db'
];

/*
|--------------------------------------------------------------------------
| PDO CONNECTION
|--------------------------------------------------------------------------
*/
try {

    if (DB_DRIVER === 'sqlite') {

        // auto create folder if missing
        $dbFolder = dirname($sqliteConfig['path']);
        if (!is_dir($dbFolder)) {
            mkdir($dbFolder, 0777, true);
        }

        $dsn = "sqlite:" . $sqliteConfig['path'];

        $pdo = new PDO($dsn);

        // important for relational integrity
        $pdo->exec("PRAGMA foreign_keys = ON");

    } else {

        $dsn = "mysql:host={$mysqlConfig['host']};port={$mysqlConfig['port']};dbname={$mysqlConfig['dbname']};charset={$mysqlConfig['charset']}";

        $pdo = new PDO(
            $dsn,
            $mysqlConfig['user'],
            $mysqlConfig['pass']
        );
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}