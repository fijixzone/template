<?php
include '../config/config.php';

header('Content-Type: application/json');

$action = $_REQUEST['action'] ?? '';
$table  = $_REQUEST['table'] ?? '';

$configs = [
    'lookup'  => ['pk' => 'lookupid',  'fields' => ['lookupdescription', 'lookuptype']],
    'account' => ['pk' => 'accountid', 'fields' => ['accountname', 'address', 'phone', 'email', 'countryid']],
    'tran'    => ['pk' => 'tranid',    'fields' => ['trandate', 'narrative', 'ref', 'amount', 'accountid']]
];

if (!isset($configs[$table])) {
    echo json_encode(['success' => false, 'error' => 'Invalid table']);
    exit;
}

$config = $configs[$table];
$pk = $config['pk'];
$allowedFields = $config['fields'];

/*
|--------------------------------------------------------------------------
| LIST
|--------------------------------------------------------------------------
*/
if ($action === 'list') {
    if ($table === 'account') {
        $sql = "SELECT a.*, COALESCE(l.lookupdescription, 'N/A') AS countryname
                FROM account a
                LEFT JOIN lookup l
                    ON a.countryid = l.lookupid
                    AND l.lookuptype = 'Country'
                ORDER BY a.accountid DESC";
    } elseif ($table === 'tran') {
        $sql = "SELECT t.*, COALESCE(a.accountname, 'N/A') AS accountname
                FROM tran t
                LEFT JOIN account a
                    ON t.accountid = a.accountid
                ORDER BY t.tranid DESC";
    } else {
        $sql = "SELECT * FROM {$table} ORDER BY {$pk} DESC";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo json_encode($stmt->fetchAll());
    exit;
}

/*
|--------------------------------------------------------------------------
| OPTIONS
|--------------------------------------------------------------------------
*/
if ($action === 'options') {
    if ($table === 'lookup' && isset($_GET['lookuptype'])) {
        $stmt = $pdo->prepare("
            SELECT lookupid as value, lookupdescription as text
            FROM lookup
            WHERE lookuptype = ?
            ORDER BY lookupdescription
        ");
        $stmt->execute([$_GET['lookuptype']]);

    } elseif ($table === 'account') {
        $stmt = $pdo->prepare("
            SELECT accountid as value, accountname as text
            FROM account
            ORDER BY accountname
        ");
        $stmt->execute();

    } else {
        echo json_encode([]);
        exit;
    }

    echo json_encode($stmt->fetchAll());
    exit;
}

/*
|--------------------------------------------------------------------------
| SAVE
|--------------------------------------------------------------------------
*/
if ($action === 'save') {
    $id = $_POST[$pk] ?? null;
    $data = [];

    foreach ($allowedFields as $f) {
        if (isset($_POST[$f])) {
            $data[$f] = $_POST[$f];
        }
    }

    try {
        if ($id) {
            $set = [];
            $params = [];

            foreach ($data as $k => $v) {
                $set[] = "{$k} = :{$k}";
                $params[":{$k}"] = $v;
            }

            $params[":{$pk}"] = $id;

            $sql = "UPDATE {$table}
                    SET " . implode(", ", $set) . "
                    WHERE {$pk} = :{$pk}";
        } else {
            $cols = array_keys($data);
            $placeholders = array_map(fn($c) => ":$c", $cols);

            $sql = "INSERT INTO {$table}
                    (" . implode(",", $cols) . ")
                    VALUES (" . implode(",", $placeholders) . ")";

            $params = array_combine(
                array_map(fn($c) => ":$c", $cols),
                $data
            );
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }

    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/
if ($action === 'delete') {
    $id = $_REQUEST['id'] ?? null;

    if (!$id) {
        echo json_encode(['success' => false, 'error' => 'ID required']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            DELETE FROM {$table}
            WHERE {$pk} = :id
        ");

        $stmt->execute([':id' => $id]);

        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }

    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);