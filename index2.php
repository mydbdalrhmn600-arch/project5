<?php
session_start();
// ✅ حماية الصفحة - فقط المسؤول يمكنه الدخول
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin'){
    header('location:index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة | إضافة منتج رياضي</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Cairo', sans-serif;
        }
        .admin-header {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            margin: 20px auto;
            border-radius: 15px;
            max-width: 90%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .main {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            margin: 20px auto;
            max-width: 600px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        h2 { color: #2a5298; font-weight: 700; margin-bottom: 25px; font-size: 28px; }
        
        select, input[type="text"] {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-family: 'Cairo', sans-serif;
            font-size: 16px;
        }
        select:focus, input[type="text"]:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.25);
        }
        
        button[name='upload'] {
            background: linear-gradient(45deg, #1ac15c, #0ae6f6);
            width: 60%;
            font-size: 16px;
            font-weight: 600;
            margin-top: 15px;
            border-radius: 25px;
            padding: 12px;
            border: none;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button[name='upload']:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(26, 193, 92, 0.3);
        }
        label {
            background: linear-gradient(45deg, #1f87cf, #0ae6f6);
            margin: 20px auto;
            display: inline-block;
            padding: 12px 30px;
            border-radius: 25px;
            color: white;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        label:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(31, 135, 207, 0.3);
        }
        a {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            transition: all 0.3s ease;
        }
        a:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
            color: white;
        }
        .back-to-shop-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
            background: linear-gradient(45deg, #1ac15c, #0ae6f6) !important;
            padding: 12px 20px;
            font-size: 14px;
            border-radius: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-decoration: none;
            color: white;
            display: inline-block;
        }
        .category-icon {
            font-size: 50px;
            margin-bottom: 15px;
            color: #2a5298;
        }
    </style>
</head>
<body>
    <?php include('config2.php'); if(!$con) die("<div style='background: red; color: white; padding: 15px; text-align: center;'>❌ خطأ: الاتصال بقاعدة البيانات فشل!</div>"); ?>

    <a href="index.php" class="back-to-shop-btn">
        <i class="fas fa-store"></i> العودة للمتجر
    </a>

    <div class="admin-header">
        <h1 style="color: #2a5298; margin: 0;"><i class="fas fa-futbol"></i> لوحة تحكم المتجر الرياضي</h1>
    </div>

    <center>
        <div class="main">
          <form action="insert.php" method="post" enctype="multipart/form-data">
            <div class="category-icon"><i class="fas fa-running"></i></div>
            <h2>إضافة منتج رياضي جديد</h2>
            
            <div style="text-align: right; width: 80%; margin: 0 auto;">
                <!-- ✅ الأقسام الجديدة (5 أقسام فقط) -->
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">
                    <i class="fas fa-list"></i> اختر القسم
                </label>
                <select name="category" required>
                    <option value="">-- اختر القسم --</option>
                    <option value="أطقم رياضية">👕 أطقم رياضية</option>
                    <option value="أحذية رياضية">👟 أحذية رياضية</option>
                    <option value="كرة القدم">⚽ كرة القدم</option>
                    <option value="زجاجات مياه">💧 زجاجات مياه</option>
                    <option value="تيشرتات رياضية">👚 تيشرتات رياضية</option>
                </select>
                
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">
                    <i class="fas fa-tag"></i> اسم المنتج
                </label>
                <input type="text" name="product_name" placeholder="مثال: حذاء رياضي Nike" required>
                
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057; margin-top: 15px;">
                    <i class="fas fa-dollar-sign"></i> السعر
                </label>
                <input type="text" name="price" placeholder="مثال: 250$" required>
            </div>
            
             <input type="file" id="file" name="image" style="display:none;" required>
             <label for="file">
                 <i class="fas fa-image"></i> اختيار صورة المنتج
             </label>
             
             <button name='upload' type="submit">
                 <i class="fas fa-cloud-upload-alt"></i> ✅ رفع المنتج
             </button>
             
             <br><br>
             <a href="products.php">
                 <i class="fas fa-eye"></i> عرض كل المنتجات
             </a>
           </form>
        </div>
    </center>
</body>
</html>