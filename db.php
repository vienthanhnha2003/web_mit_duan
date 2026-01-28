<?php
$conn = new mysqli("localhost", "root", "", "quan_ly_thuoc");
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Lỗi kết nối");
}
//cập nhật dữ liệu