<?php
include 'common.php';

$action = $_REQUEST['action'] ?? '';

if ($action === 'list') {

    $sql = "SELECT registryid, tenantname, logincode, dbtype, expirydate, status
            FROM registry
            ORDER BY registryid DESC";

    $stmt = $pdo->query($sql);
    json($stmt->fetchAll(PDO::FETCH_ASSOC));
}

if ($action === 'get') {

    $id = $_GET['id'] ?? 0;

    $stmt = $pdo->prepare("SELECT * FROM registry WHERE registryid=?");
    $stmt->execute([$id]);

    json($stmt->fetch(PDO::FETCH_ASSOC));
}

if ($action === 'save') {

    $id = $_POST['registryid'] ?? null;

    $data = [
        'tenantname' => $_POST['tenantname'] ?? '',
        'logincode'  => $_POST['logincode'] ?? '',
        'taxno'      => $_POST['taxno'] ?? '',
        'address'    => $_POST['address'] ?? '',
        'phone'      => $_POST['phone'] ?? '',
        'email'      => $_POST['email'] ?? '',

        'dbtype'     => $_POST['dbtype'] ?? '',
        'dbhost'     => $_POST['dbhost'] ?? '',
        'dbport'     => $_POST['dbport'] ?? '',
        'dbname'     => $_POST['dbname'] ?? '',
        'dbuser'     => $_POST['dbuser'] ?? '',
        'dbpassword' => $_POST['dbpassword'] ?? '',
        'dbpath'     => $_POST['dbpath'] ?? '',

        'expirydate' => $_POST['expirydate'] ?? '',
        'status'     => $_POST['status'] ?? 1,
        'maxusers'   => $_POST['maxusers'] ?? 10,
    ];

    try {
        if ($id) {
            $sql = "UPDATE registry SET 
                        tenantname=:tenantname,
                        logincode=:logincode,
                        taxno=:taxno,
                        address=:address,
                        phone=:phone,
                        email=:email,
                        dbtype=:dbtype,
                        dbhost=:dbhost,
                        dbport=:dbport,
                        dbname=:dbname,
                        dbuser=:dbuser,
                        dbpassword=:dbpassword,
                        dbpath=:dbpath,
                        expirydate=:expirydate,
                        status=:status,
                        maxusers=:maxusers
                    WHERE registryid=:id";
            $data['id'] = $id;
        } else {
            $sql = "INSERT INTO registry (
                        tenantname,logincode,taxno,address,phone,email,
                        dbtype,dbhost,dbport,dbname,dbuser,dbpassword,dbpath,
                        expirydate,status,maxusers
                    ) VALUES (
                        :tenantname,:logincode,:taxno,:address,:phone,:email,
                        :dbtype,:dbhost,:dbport,:dbname,:dbuser,:dbpassword,:dbpath,
                        :expirydate,:status,:maxusers
                    )";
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

    $stmt = $pdo->prepare("DELETE FROM registry WHERE registryid=?");
    $stmt->execute([$id]);

    json(['success'=>true]);
}

json(['success'=>false,'error'=>'Invalid action']);