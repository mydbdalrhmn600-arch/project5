<?php
session_start();
// ✅ حماية الصفحة - فقط المسؤول يمكنه الدخول
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin'){
    header('location:index.php');
    exit();
}

// فحص وجود الملف
if (!file_exists('config2.php')) {
    die("❌ خطأ: ملف config2.php غير موجود!");
}

include('config2.php');

// التحقق من الاتصال
if (!isset($con) || !$con) {
    die("❌ خطأ: الاتصال بقاعدة البيانات غير متوفر!");
}

$ID = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($ID > 0){
    // Get product name for better feedback
    $product_query = mysqli_query($con, "SELECT name FROM products WHERE id=$ID");
    
    if($product_query && mysqli_num_rows($product_query) > 0){
        $product = mysqli_fetch_array($product_query);
        $product_name = $product['name'];
        
        if(mysqli_query($con, "DELETE FROM products WHERE id=$ID")){
            header('location: products.php?deleted='.urlencode($product_name));
        }else{
            die("❌ خطأ في حذف المنتج: " . mysqli_error($con));
        }
    }else{
        die("❌ خطأ: المنتج غير موجود!");
    }
}else{
    die("❌ خطأ: رقم المنتج غير صالح!");
}
exit();
?>