<?php
require 'db.php';

$action = $_POST['action'] ?? '';

if ($action == 'fetch') {
    $rs = $conn->query("SELECT * FROM danh_muc ORDER BY id DESC");
    $data = [];
    while ($row = $rs->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
}

/* THÊM */
if ($action == 'insert') {
    $ten = $_POST['ten'];
    $moTa = $_POST['moTa'];

    $stmt = $conn->prepare("INSERT INTO danh_muc(ten_danh_muc, mo_ta) VALUES (?,?)");
    $stmt->bind_param("ss", $ten, $moTa);
    echo $stmt->execute();
}

/* CẬP NHẬT */
if ($action == 'update') {
    $id = $_POST['id'];
    $ten = $_POST['ten'];
    $moTa = $_POST['moTa'];

    $stmt = $conn->prepare("UPDATE danh_muc SET ten_danh_muc=?, mo_ta=? WHERE id=?");
    $stmt->bind_param("ssi", $ten, $moTa, $id);
    echo $stmt->execute();
}

/* XÓA */
if ($action == 'delete') {
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM danh_muc WHERE id=?");
    $stmt->bind_param("i", $id);
    echo $stmt->execute();
}
