<?php
// تعزيز الأمان وإضافة فحص الاتصال
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shop_db";

// إنشاء الاتصال
$con = mysqli_connect($servername, $username, $password, $dbname);

// فحص الاتصال
if (!$con) {
    die("❌ فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// تعيين الترميز
mysqli_set_charset($con, "utf8mb4");
?>