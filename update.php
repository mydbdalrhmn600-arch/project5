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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج الرياضي</title>
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Cairo', sans-serif;
        }
        .update-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin: 50px auto;
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }
        .current-image {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 15px;
            margin: 20px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 { color: #2a5298; font-weight: 700; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; text-align: right; }
        label { font-weight: 600; margin-bottom: 8px; display: block; color: #495057; }
        
        select, input[type="text"] {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            font-family: 'Cairo', sans-serif;
        }
        select:focus, input[type="text"]:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.25);
            background: white;
        }
        
        button[name="update"] {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            width: 60%;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
            border-radius: 25px;
            padding: 12px;
            border: none;
            color: white;
            cursor: pointer;
        }
        button[name="update"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(243, 156, 18, 0.3);
        }
        .back-link {
            background: linear-gradient(45deg, #1f87cf, #0ae6f6);
            padding: 12px 30px;
            color: white;
            border-radius: 25px;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
        }
        .back-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(31, 135, 207, 0.3);
            color: white;
        }
    </style>
</head>
<body>
    <?php include('config2.php'); if(!$con) die("<div style='background: red; color: white; padding: 15px; text-align: center;'>❌ خطأ: الاتصال بقاعدة البيانات فشل!</div>"); ?>

    <?php
    $ID = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if($ID == 0) die("<div style='background: red; color: white; padding: 15px; text-align: center;'>❌ خطأ: رقم المنتج غير صالح!</div>");
    
    $up = mysqli_query($con, "SELECT * FROM products WHERE id = $ID");
    if(!$up) die("<div style='background: red; color: white; padding: 15px; text-align: center;'>❌ خطأ: ".mysqli_error($con)."</div>");
    
    $data = mysqli_fetch_array($up);
    if(!$data) die("<div style='background: red; color: white; padding: 15px; text-align: center;'>❌ خطأ: المنتج غير موجود!</div>");
    
    // فصل القسم عن الاسم
    $full_name = $data['name'];
    $parts = explode("|", $full_name);
    
    if(count($parts) == 2){
        $current_category = $parts[0];
        $current_name = $parts[1];
    }else{
        $current_category = "";
        $current_name = $full_name;
    }
    ?>
    
    <center>
        <div class="update-container">
            <h2><i class="fas fa-edit"></i> تعديل المنتج الرياضي</h2>
            
            <form action="up.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                
                <div class="form-group">
                    <label for="category"><i class="fas fa-list"></i> القسم:</label>
                    <select name="category" required>
                        <option value="">-- اختر القسم --</option>
                        <option value="أطقم رياضية" <?php if($current_category == "أطقم رياضية") echo "selected"; ?>>👕 أطقم رياضية</option>
                        <option value="أحذية رياضية" <?php if($current_category == "أحذية رياضية") echo "selected"; ?>>👟 أحذية رياضية</option>
                        <option value="كرة القدم" <?php if($current_category == "كرة القدم") echo "selected"; ?>>⚽ كرة القدم</option>
                        <option value="زجاجات مياه" <?php if($current_category == "زجاجات مياه") echo "selected"; ?>>💧 زجاجات مياه</option>
                        <option value="تيشرتات رياضية" <?php if($current_category == "تيشرتات رياضية") echo "selected"; ?>>👚 تيشرتات رياضية</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="name"><i class="fas fa-tag"></i> اسم المنتج:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($current_name); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="price"><i class="fas fa-dollar-sign"></i> السعر:</label>
                    <input type="text" name="price" value="<?php echo htmlspecialchars($data['price']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>الصورة الحالية:</label><br>
                    <img src="<?php echo htmlspecialchars($data['image']); ?>" class="current-image" alt="الصورة الحالية">
                </div>
                
                <input type="file" id="file" name="image" style="display:none;">
                <label for="file" style="background: linear-gradient(45deg, #1f87cf, #0ae6f6); color: white; padding: 12px 30px; border-radius: 25px; cursor: pointer; display: inline-block; font-weight: 600;">
                    <i class="fas fa-image"></i> تحديث الصورة
                </label>
                
                <button name="update" type="submit">
                    <i class="fas fa-sync-alt"></i> تحديث المنتج
                </button>
            </form>
            
            <a href="products.php" class="back-link">
                <i class="fas fa-arrow-left"></i> العودة للمنتجات
            </a>
        </div>
    </center>
</body>
</html>