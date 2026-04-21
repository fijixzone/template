<?php
/*
|--------------------------------------------------------------------------
| ALL-IN-ONE DATABASE UTILITY
|--------------------------------------------------------------------------
| Examples:
|
| Create structure only:
| migrate.php?mode=create&db=mysql
| migrate.php?mode=create&db=sqlite
|
| Create + seed sample data:
| migrate.php?mode=seed&db=mysql
| migrate.php?mode=seed&db=sqlite
|
| Full create + seed:
| migrate.php?mode=setup&db=mysql
| migrate.php?mode=setup&db=sqlite
|
| Migrate data:
| migrate.php?mode=migrate&from=mysql&to=sqlite
| migrate.php?mode=migrate&from=sqlite&to=mysql
*/

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
|--------------------------------------------------------------------------
| CONFIG
|--------------------------------------------------------------------------
*/
$mysql = [
    'host' => 'localhost',
    'port' => '3307',
    'dbname' => 'testdata',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
];

$sqlite = [
    'path' => __DIR__ . '/database/app.db'
];

/*
|--------------------------------------------------------------------------
| CONNECTIONS
|--------------------------------------------------------------------------
*/
function connectMysql($cfg)
{
    $dsn = "mysql:host={$cfg['host']};port={$cfg['port']};dbname={$cfg['dbname']};charset={$cfg['charset']}";

    return new PDO($dsn, $cfg['user'], $cfg['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
}

function connectSqlite($cfg)
{
    $folder = dirname($cfg['path']);

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $pdo = new PDO("sqlite:" . $cfg['path']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("PRAGMA foreign_keys = ON");

    return $pdo;
}

/*
|--------------------------------------------------------------------------
| CREATE TABLES
|--------------------------------------------------------------------------
*/
function createStructure($pdo, $dbType)
{
    if ($dbType === 'mysql') {

        $sql = "
        CREATE TABLE IF NOT EXISTS lookup (
            lookupid INT AUTO_INCREMENT PRIMARY KEY,
            lookupdescription VARCHAR(50) NOT NULL,
            lookuptype VARCHAR(20) NOT NULL
        );

        CREATE TABLE IF NOT EXISTS account (
            accountid INT AUTO_INCREMENT PRIMARY KEY,
            accountname VARCHAR(50) NOT NULL,
            address VARCHAR(100),
            phone VARCHAR(30),
            email VARCHAR(60),
            countryid INT,
            FOREIGN KEY (countryid) REFERENCES lookup(lookupid)
        );

        CREATE TABLE IF NOT EXISTS tran (
            tranid INT AUTO_INCREMENT PRIMARY KEY,
            trandate DATE NOT NULL,
            narrative VARCHAR(250),
            ref VARCHAR(25),
            amount DECIMAL(10,2) DEFAULT 0,
            accountid INT,
            FOREIGN KEY (accountid) REFERENCES account(accountid)
        );
        CREATE TABLE IF NOT EXISTS registry (
            registryid INT AUTO_INCREMENT PRIMARY KEY,
            tenantname VARCHAR(100) NOT NULL,

            logincode VARCHAR(50) NOT NULL UNIQUE,
            taxno VARCHAR(30),

            address VARCHAR(150),
            phone VARCHAR(30),
            email VARCHAR(80),

            dbtype VARCHAR(20) NOT NULL,
            dbhost VARCHAR(100),
            dbport VARCHAR(10),
            dbname VARCHAR(100),
            dbuser VARCHAR(60),
            dbpassword VARCHAR(255),
            dbpath VARCHAR(255),

            expirydate DATE NOT NULL,

            status TINYINT DEFAULT 1,
            maxusers INT DEFAULT 10,

            config TEXT,
            configlog TEXT,

            lastverified DATETIME,
            lastlogin DATETIME,

            `create` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `update` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        );
        ";

    } else {

        $sql = "
        CREATE TABLE IF NOT EXISTS lookup (
            lookupid INTEGER PRIMARY KEY AUTOINCREMENT,
            lookupdescription TEXT NOT NULL,
            lookuptype TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS account (
            accountid INTEGER PRIMARY KEY AUTOINCREMENT,
            accountname TEXT NOT NULL,
            address TEXT,
            phone TEXT,
            email TEXT,
            countryid INTEGER,
            FOREIGN KEY (countryid) REFERENCES lookup(lookupid)
        );

        CREATE TABLE IF NOT EXISTS tran (
            tranid INTEGER PRIMARY KEY AUTOINCREMENT,
            trandate TEXT NOT NULL,
            narrative TEXT,
            ref TEXT,
            amount NUMERIC(10,2) DEFAULT 0,
            accountid INTEGER,
            FOREIGN KEY (accountid) REFERENCES account(accountid)
        );
        CREATE TABLE IF NOT EXISTS registry (
            registryid INTEGER PRIMARY KEY AUTOINCREMENT,
            tenantname TEXT NOT NULL,

            logincode TEXT NOT NULL UNIQUE,
            taxno TEXT,

            address TEXT,
            phone TEXT,
            email TEXT,

            dbtype TEXT NOT NULL,
            dbhost TEXT,
            dbport TEXT,
            dbname TEXT,
            dbuser TEXT,
            dbpassword TEXT,
            dbpath TEXT,

            expirydate TEXT NOT NULL,

            status INTEGER DEFAULT 1,
            maxusers INTEGER DEFAULT 10,

            config TEXT,
            configlog TEXT,

            lastverified TEXT,
            lastlogin TEXT,

            `create` TEXT DEFAULT CURRENT_TIMESTAMP,
            `update` TEXT DEFAULT CURRENT_TIMESTAMP
        );
        ";
    }

    $pdo->exec($sql);
}

/*
|--------------------------------------------------------------------------
| SEED DATA
|--------------------------------------------------------------------------
*/
function seedData($pdo)
{
    $exists = $pdo->query("SELECT COUNT(*) FROM lookup")->fetchColumn();

    if ($exists > 0) {
        return "Seed skipped (data already exists)";
    }

    $pdo->beginTransaction();

    try {

        $pdo->exec("
            INSERT INTO lookup (lookupdescription, lookuptype) VALUES
            ('Fiji', 'Country'),
            ('Australia', 'Country'),
            ('New Zealand', 'Country'),
            ('Finance', 'Department'),
            ('IT', 'Department');
        ");

        $pdo->exec("
            INSERT INTO account (accountname, address, phone, email, countryid) VALUES
            ('James Main Account', 'Suva, Fiji', '1234567', 'james@example.com', 1),
            ('Demo Account', 'Sydney', '7654321', 'demo@example.com', 2);
        ");

        $pdo->exec("
            INSERT INTO tran (trandate, narrative, ref, amount, accountid) VALUES
            ('2026-04-17', 'Opening Balance', 'OB001', 1000.00, 1),
            ('2026-04-17', 'Office Expense', 'EXP001', -250.00, 1),
            ('2026-04-17', 'Customer Payment', 'PAY001', 500.00, 2);
        ");

        $pdo->exec("
            INSERT INTO registry 
            (tenantname, logincode, taxno, address, phone, email,
            dbtype, dbhost, dbport, dbname, dbuser, dbpassword, dbpath,
            expirydate, status, maxusers)
            VALUES

            -- ================= MYSQL =================
            ('Acme Corp', 'ACME01', 'TX1001', 'Suva Fiji', '9991111', 'acme@test.com',
            'mysql', 'localhost', '3307', 'acme_db', 'root', '', NULL,
            '2026-12-31', 1, 15),

            ('Beta Ltd', 'BETA01', 'TX2002', 'Nadi Fiji', '9992222', 'beta@test.com',
            'mysql', 'localhost', '3307', 'beta_db', 'root', '', NULL,
            '2026-11-30', 1, 10),

            -- ================= SQLITE =================
            ('Local Shop', 'LOCAL01', 'TX3003', 'Lautoka', '9993333', 'local@test.com',
            'sqlite', NULL, NULL, NULL, NULL, NULL, 'database/local.db',
            '2026-10-31', 1, 5),

            ('Demo Tenant', 'DEMO01', 'TX4004', 'Labasa', '9994444', 'demo@test.com',
            'sqlite', NULL, NULL, NULL, NULL, NULL, 'database/demo.db',
            '2026-09-30', 0, 3)
        ");

        $pdo->commit();

        return "Sample data inserted";

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/*
|--------------------------------------------------------------------------
| MIGRATE TABLE
|--------------------------------------------------------------------------
*/
function migrateTable($source, $target, $table)
{
    $rows = $source->query("SELECT * FROM {$table}")
                   ->fetchAll(PDO::FETCH_ASSOC);

    if (!$rows) {
        return 0;
    }

    $target->exec("DELETE FROM {$table}");

    $count = 0;

    foreach ($rows as $row) {

        $cols = array_keys($row);

        $sql = "INSERT INTO {$table} (" .
            implode(',', $cols) .
            ") VALUES (" .
            implode(',', array_map(fn($c) => ':' . $c, $cols)) .
            ")";

        $stmt = $target->prepare($sql);
        $stmt->execute($row);

        $count++;
    }

    return $count;
}

/*
|--------------------------------------------------------------------------
| MAIN
|--------------------------------------------------------------------------
*/
$mode = $_GET['mode'] ?? 'setup';

echo "<h2>Database Utility</h2>";

if (in_array($mode, ['create', 'seed', 'setup'])) {

    $db = $_GET['db'] ?? 'sqlite';

    $pdo = ($db === 'mysql')
        ? connectMysql($mysql)
        : connectSqlite($sqlite);

    if ($mode === 'create' || $mode === 'setup') {
        createStructure($pdo, $db);
        echo "<p>✅ Structure created for <b>{$db}</b></p>";
    }

    if ($mode === 'seed' || $mode === 'setup') {
        echo "<p>✅ " . seedData($pdo) . "</p>";
    }

    exit;
}

if ($mode === 'migrate') {

    $from = $_GET['from'] ?? 'mysql';
    $to   = $_GET['to'] ?? 'sqlite';

    $source = ($from === 'mysql')
        ? connectMysql($mysql)
        : connectSqlite($sqlite);

    $target = ($to === 'mysql')
        ? connectMysql($mysql)
        : connectSqlite($sqlite);

    createStructure($target, $to);

    $total = 0;

    $total += migrateTable($source, $target, 'lookup');
    $total += migrateTable($source, $target, 'account');
    $total += migrateTable($source, $target, 'tran');
    $total += migrateTable($source, $target, 'registry');

    echo "<p>✅ Full migration completed</p>";
    echo "<p><b>{$total}</b> rows copied from <b>{$from}</b> to <b>{$to}</b></p>";

    exit;
}

echo "<p>❌ Invalid mode</p>";