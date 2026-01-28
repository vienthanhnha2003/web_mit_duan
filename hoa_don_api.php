<?php
require 'db.php';
$action = $_POST['action'] ?? '';

if($action=='loadNguoiDung'){
    echo json_encode($conn->query("SELECT * FROM nguoi_dung")->fetch_all(MYSQLI_ASSOC));
}

if($action=='loadThuoc'){
    echo json_encode($conn->query("SELECT * FROM thuoc")->fetch_all(MYSQLI_ASSOC));
}

if($action=='save'){
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "INSERT INTO hoa_don(nguoi_dung_id, ngay_ban, tong_tien) VALUES (?,?,?)"
    );
    $stmt->bind_param("isd", $_POST['nguoi_dung_id'], $_POST['ngay_ban'], $_POST['tong_tien']);
    $stmt->execute();
    $hoa_don_id = $conn->insert_id;

    $cart = json_decode($_POST['cart'], true);
    foreach($cart as $c){
        $stmt = $conn->prepare(
            "INSERT INTO chi_tiet_hoa_don(hoa_don_id, thuoc_id, so_luong, don_gia, thanh_tien)
             VALUES (?,?,?,?,?)"
        );
        $stmt->bind_param("iiidd", $hoa_don_id, $c['thuoc_id'], $c['sl'], $c['gia'], $c['tt']);
        $stmt->execute();

        // trừ kho
        $conn->query("UPDATE thuoc SET so_luong = so_luong - {$c['sl']} WHERE id = {$c['thuoc_id']}");
    }

    $conn->commit();
}
