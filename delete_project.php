<?php
session_start();
require 'config.php';

if(!isset($_SESSION['admin'])){
    echo "error";
    exit;
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // حذف الصورة من السيرفر أولاً
    $stmt = $conn->prepare("SELECT image FROM projects WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

    if($image && file_exists('uploads/'.$image)){
        unlink('uploads/'.$image);
    }

    // حذف المشروع من قاعدة البيانات
    $stmt = $conn->prepare("DELETE FROM projects WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo "success";
    } else {
        echo "error";
    }
    $stmt->close();
} else {
    echo "error";
}
