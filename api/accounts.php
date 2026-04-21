<?php
include 'common.php';

$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {
    // ✅ ONLY required fields
    $sql = "SELECT a.accountid, a.accountname, a.address, a.phone, a.email,
                   COALESCE(l.lookupdescription,'N/A') AS countryname
            FROM account a
            LEFT JOIN lookup l 
              ON a.countryid = l.lookupid AND l.lookuptype='Country'
            ORDER BY a.accountid DESC";

    $stmt = $pdo->query($sql);
    json($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action === 'get') {
    // ✅ FULL DATA FOR EDIT
    $id = $_GET['id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM account WHERE accountid=?");
    $stmt->execute([$id]);

    json($stmt->fetch(PDO::FETCH_ASSOC));
}

if ($action === 'options') {
    $stmt = $pdo->query("SELECT accountid as value, accountname as text FROM account ORDER BY accountname");
    json($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action === 'save') {
    $id = $_POST['accountid'] ?? null;

    $data = [
        'accountname' => $_POST['accountname'] ?? '',
        'address'     => $_POST['address'] ?? '',
        'phone'       => $_POST['phone'] ?? '',
        'email'       => $_POST['email'] ?? '',
        'countryid'   => $_POST['countryid'] ?? null
    ];

    try {
        if ($id) {
            $sql = "UPDATE account SET 
                        accountname=:accountname,
                        address=:address,
                        phone=:phone,
                        email=:email,
                        countryid=:countryid
                    WHERE accountid=:id";
            $data['id'] = $id;
        } else {
            $sql = "INSERT INTO account (accountname,address,phone,email,countryid)
                    VALUES (:accountname,:address,:phone,:email,:countryid)";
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

    $stmt = $pdo->prepare("DELETE FROM account WHERE accountid=?");
    $stmt->execute([$id]);

    json(['success'=>true]);
}

json(['success'=>false,'error'=>'Invalid action']);