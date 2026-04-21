<?php
include 'common.php';

$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    // ✅ ONLY display fields
    $sql = "SELECT t.tranid, t.trandate, t.narrative, t.ref, t.amount,
                   COALESCE(a.accountname,'N/A') AS accountname
            FROM tran t
            LEFT JOIN account a ON t.accountid = a.accountid
            ORDER BY t.tranid DESC";

    $stmt = $pdo->query($sql);
    json($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action === 'get') {
    // ✅ FULL DATA FOR EDIT
    $id = $_GET['id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM tran WHERE tranid=?");
    $stmt->execute([$id]);

    json($stmt->fetch(PDO::FETCH_ASSOC));
}

if ($action === 'save') {
    $id = $_POST['tranid'] ?? null;

    $data = [
        'trandate'  => $_POST['trandate'] ?? '',
        'narrative' => $_POST['narrative'] ?? '',
        'ref'       => $_POST['ref'] ?? '',
        'amount'    => $_POST['amount'] ?? 0,
        'accountid' => $_POST['accountid'] ?? null
    ];

    try {
        if ($id) {
            $sql = "UPDATE tran SET 
                        trandate=:trandate,
                        narrative=:narrative,
                        ref=:ref,
                        amount=:amount,
                        accountid=:accountid
                    WHERE tranid=:id";
            $data['id'] = $id;
        } else {
            $sql = "INSERT INTO tran (trandate,narrative,ref,amount,accountid)
                    VALUES (:trandate,:narrative,:ref,:amount,:accountid)";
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

    $stmt = $pdo->prepare("DELETE FROM tran WHERE tranid=?");
    $stmt->execute([$id]);

    json(['success'=>true]);
}

json(['success'=>false,'error'=>'Invalid action']);