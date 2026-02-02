<?php
session_start();
// ✅ حماية الصفحة - فقط المسؤول يمكنه الدخول
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin'){
    header('location:index.php');
    exit();
}

if (!file_exists('config2.php')) {
    die("❌ خطأ: ملف config2.php غير موجود!");
}

include('config2.php');

if (!$con) {
    die("❌ خطأ: الاتصال بقاعدة البيانات غير متوفر!");
}

if(isset($_POST['update'])){
    $ID = intval($_POST['id']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $product_name = mysqli_real_escape_string($con, $_POST['name']);
    $PRICE = mysqli_real_escape_string($con, $_POST['price']);
    
    // ✅ دمج القسم مع الاسم مرة أخرى
    $NAME = $category . "|" . $product_name;
    
    if(!empty($_FILES['image']['name']) && $_FILES['image']['error'] == 0){
        $image_location = $_FILES['image']['tmp_name'];
        $image_name = $_FILES['image']['name'];
        
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        $file_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed_types)){
            if (!is_dir('images')) {
                mkdir('images', 0755, true);
            }
            
            if(move_uploaded_file($image_location, 'images/'.$image_name)){
                $image_up = "images/".$image_name;
                $update = "UPDATE products SET name='$NAME', price='$PRICE', image='$image_up' WHERE id=$ID";
            }else{
                die("❌ خطأ: فشل رفع الصورة!");
            }
        }else{
            die("❌ خطأ: نوع الملف غير مسموح!");
        }
    }else{
        $update = "UPDATE products SET name='$NAME', price='$PRICE' WHERE id=$ID";
    }
    
    if(mysqli_query($con, $update)){
        header('location: products.php?updated='.urlencode($product_name));
    }else{
        die("❌ خطأ في التحديث: " . mysqli_error($con));
    }
    exit();
}else{
    die("❌ خطأ: لم يتم إرسال البيانات!");
}
?>