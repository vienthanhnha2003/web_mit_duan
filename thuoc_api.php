<?php
require 'db.php';

$action = $_POST['action'] ?? '';

/* LOAD THUỐC */
if ($action == 'fetch') {
    $sql = "
        SELECT t.*, d.ten_danh_muc 
        FROM thuoc t 
        JOIN danh_muc d ON t.danh_muc_id = d.id
        ORDER BY t.id DESC
    ";
    $rs = $conn->query($sql);
    $data = [];
    while ($row = $rs->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
}

/* LOAD DANH MỤC */
if ($action == 'loadDanhMuc') {
    $rs = $conn->query("SELECT * FROM danh_muc");
    $data = [];
    while ($row = $rs->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
}

/* THÊM */
if ($action == 'insert') {
    $stmt = $conn->prepare("
        INSERT INTO thuoc
        (ten_thuoc, ma_thuoc, danh_muc_id, don_vi, gia_nhap, gia_ban, so_luong, han_su_dung, nha_san_xuat)
        VALUES (?,?,?,?,?,?,?,?,?)
    ");
    $stmt->bind_param(
        "ssissdiss",
        $_POST['ten_thuoc'],
        $_POST['ma_thuoc'],
        $_POST['danh_muc_id'],
        $_POST['don_vi'],
        $_POST['gia_nhap'],
        $_POST['gia_ban'],
        $_POST['so_luong'],
        $_POST['han_su_dung'],
        $_POST['nha_san_xuat']
    );
    echo $stmt->execute();
}

/* CẬP NHẬT */
if ($action == 'update') {
    $stmt = $conn->prepare("
        UPDATE thuoc SET
        ten_thuoc=?, ma_thuoc=?, danh_muc_id=?, don_vi=?,
        gia_nhap=?, gia_ban=?, so_luong=?, han_su_dung=?, nha_san_xuat=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "ssissdissi",
        $_POST['ten_thuoc'],
        $_POST['ma_thuoc'],
        $_POST['danh_muc_id'],
        $_POST['don_vi'],
        $_POST['gia_nhap'],
        $_POST['gia_ban'],
        $_POST['so_luong'],
        $_POST['han_su_dung'],
        $_POST['nha_san_xuat'],
        $_POST['id']
    );
    echo $stmt->execute();
}

/* XÓA */
if ($action == 'delete') {
    $stmt = $conn->prepare("DELETE FROM thuoc WHERE id=?");
    $stmt->bind_param("i", $_POST['id']);
    echo $stmt->execute();
}
