<?php
include 'common.php';

$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    $stmt = $pdo->query("SELECT lookupid, lookupdescription, lookuptype FROM lookup ORDER BY lookupid DESC");
    json($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action === 'options') {
    $type = $_GET['lookuptype'] ?? '';

    $stmt = $pdo->prepare("SELECT lookupid as value, lookupdescription as text 
                           FROM lookup WHERE lookuptype=? ORDER BY lookupdescription");
    $stmt->execute([$type]);

    json($stmt->fetchAll(PDO::FETCH_ASSOC));
}
if ($action === 'get') {
    $id = $_GET['id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM lookup WHERE lookupid=?");
    $stmt->execute([$id]);

    json($stmt->fetch(PDO::FETCH_ASSOC));
}
if ($action === 'save') {
    $id = $_POST['lookupid'] ?? null;

    $data = [
        'lookupdescription' => $_POST['lookupdescription'] ?? '',
        'lookuptype'        => $_POST['lookuptype'] ?? ''
    ];

    try {
        if ($id) {
            $sql = "UPDATE lookup SET 
                        lookupdescription=:lookupdescription,
                        lookuptype=:lookuptype
                    WHERE lookupid=:id";
            $data['id'] = $id;
        } else {
            $sql = "INSERT INTO lookup (lookupdescription,lookuptype)
                    VALUES (:lookupdescription,:lookuptype)";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        json(['success'=>true]);
    } catch(Exception $e){
        json(['success'=>false,'error'=>$e->getMessage()]);
    }
}

if ($action === 'delete') {
    $id = $_REQUEST['id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM lookup WHERE lookupid=?");
    $stmt->execute([$id]);

    json(['success'=>true]);
}

json(['success'=>false,'error'=>'Invalid action']);