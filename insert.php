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

if(isset($_POST['upload'])){
    // ✅ دمج القسم مع الاسم بفاصل |
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $product_name = mysqli_real_escape_string($con, $_POST['product_name']);
    $PRICE = mysqli_real_escape_string($con, $_POST['price']);
    
    // تخزين القسم والاسم معاً: "كرة القدم|حذاء رياضي"
    $NAME = $category . "|" . $product_name;
    
    if(!isset($_FILES['image']) || $_FILES['image']['error'] != 0){
        die("❌ خطأ: لم يتم رفع الصورة بشكل صحيح!");
    }
    
    $image_location = $_FILES['image']['tmp_name'];
    $image_name = $_FILES['image']['name'];
    
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
    $file_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
    
    if(in_array($file_ext, $allowed_types)){
        if (!is_dir('images')) {
            mkdir('images', 0755, true);
        }
        
        $upload_path = 'images/'.$image_name;
        if(move_uploaded_file($image_location, $upload_path)){
            $image_up = "images/".$image_name;
            $insert = "INSERT INTO products (name, price, image) VALUES ('$NAME', '$PRICE', '$image_up')";
            
            if(mysqli_query($con, $insert)){
                header('location: index2.php?success='.urlencode($product_name));
            }else{
                die("❌ خطأ في الاستعلام: " . mysqli_error($con));
            }
        }else{
            die("❌ خطأ: فشل نقل الملف المرفوع!");
        }
    }else{
        die("❌ خطأ: نوع الملف غير مسموح! (jpg, jpeg, png, gif فقط)");
    }
    exit();
}else{
    die("❌ خطأ: لم يتم إرسال البيانات بشكل صحيح!");
}
?>