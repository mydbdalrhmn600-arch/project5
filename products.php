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
    <title>المنتجات المتوفرة | لوحة الإدارة</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%), url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1920');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        .main-layout {
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
            gap: 20px;
            padding: 20px;
        }
        
        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        .sidebar h3 {
            color: #2a5298;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #1ac15c;
            font-size: 20px;
        }
        
        .category-list {
            list-style: none;
        }
        
        .category-list li {
            margin-bottom: 10px;
        }
        
        .category-list a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            background: #f8f9fa;
            border-radius: 10px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
            border-right: 4px solid transparent;
        }
        
        .category-list a:hover, .category-list a.active {
            background: linear-gradient(45deg, #2a5298, #1e3c72);
            color: white;
            border-right-color: #1ac15c;
            transform: translateX(-5px);
        }
        
        .category-list i {
            font-size: 20px;
            width: 30px;
            text-align: center;
        }
        
        .content {
            flex: 1;
        }
        
        .header-overlay {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .header-overlay h1 {
            color: #2a5298;
            margin: 0;
            font-size: 28px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        /* ✅ تنسيق الصور - واضحة وكاملة */
        .product-image-container {
            width: 100%;
            height: 250px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain; /* ✅ الصورة كاملة دون قص */
            padding: 15px;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-info {
            padding: 25px;
            text-align: center;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .category-badge {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .product-name {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin: 12px 0;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.4;
        }
        
        .product-price {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
            padding: 10px 30px;
            border-radius: 25px;
            font-weight: 700;
            display: inline-block;
            margin: 15px 0;
            font-size: 22px;
        }
        
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        
        .btn-edit, .btn-delete {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .btn-edit {
            background: linear-gradient(45deg, #3498db, #2980b9);
        }
        
        .btn-delete {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
        }
        
        .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .add-product-btn {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: linear-gradient(45deg, #1ac15c, #0ae6f6);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            z-index: 1000;
            text-decoration: none;
        }
        
        .add-product-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            color: white;
        }
        
        .back-to-shop {
            position: fixed;
            top: 20px;
            left: 20px;
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 600;
            text-decoration: none;
            z-index: 1000;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .empty-message {
            text-align: center;
            padding: 80px;
            color: white;
            font-size: 24px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            margin: 20px;
        }
        
        @media (max-width: 968px) {
            .main-layout {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                position: static;
            }
        }
    </style>
</head>
<body>
    <?php include('config2.php'); if(!$con) die("<div style='color: white; text-align: center; padding: 20px;'>❌ خطأ: الاتصال بقاعدة البيانات فشل!</div>"); ?>

    <a href="index.php" class="back-to-shop">
        <i class="fas fa-store"></i> العودة للمتجر
    </a>

    <?php
    $sidebar_categories = array(
        'أطقم رياضية' => 'fa-tshirt',
        'أحذية رياضية' => 'fa-shoe-prints',
        'كرة القدم' => 'fa-futbol',
        'زجاجات مياه' => 'fa-tint',
        'تيشرتات رياضية' => 'fa-user-tie'
    );
    
    $query = "SELECT * FROM products";
    if(isset($_GET['cat'])){
        $selected_cat = mysqli_real_escape_string($con, urldecode($_GET['cat']));
        $query .= " WHERE name LIKE '$selected_cat|%'";
    }
    $query .= " ORDER BY id DESC";
    $result = mysqli_query($con, $query);
    ?>

    <div class="main-layout">

        <aside class="sidebar">
            <h3><i class="fas fa-list-ul"></i> أقسام المنتجات</h3>
            <ul class="category-list">
                <li>
                    <a href="products.php" class="<?php echo !isset($_GET['cat']) ? 'active' : ''; ?>">
                        <i class="fas fa-th-large"></i> جميع المنتجات
                    </a>
                </li>
                <?php 
                foreach($sidebar_categories as $cat => $icon): 
                    $active = (isset($_GET['cat']) && $_GET['cat'] == urlencode($cat)) ? 'active' : '';
                ?>
                <li>
                    <a href="?cat=<?php echo urlencode($cat); ?>" class="<?php echo $active; ?>">
                        <i class="fas <?php echo $icon; ?>"></i> <?php echo $cat; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <div class="content">
            
            <div class="header-overlay">
                <h1>
                    <i class="fas fa-cogs"></i> 
                    <?php 
                    if(isset($_GET['cat'])){
                        echo 'منتجات ' . htmlspecialchars(urldecode($_GET['cat'])) . ' المتوفرة';
                    }else{
                        echo 'جميع المنتجات المتوفرة';
                    }
                    ?>
                </h1>
            </div>

            <div class="products-grid">
                <?php
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_array($result)){
                        $full_name = $row['name'];
                        $parts = explode("|", $full_name);
                        
                        if(count($parts) == 2){
                            $category = $parts[0];
                            $product_name = $parts[1];
                        }else{
                            $category = "غير مصنف";
                            $product_name = $full_name;
                        }
                ?>
                <div class="product-card">
                    <!-- ✅ حاوية الصورة الجديدة -->
                    <div class="product-image-container">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($product_name); ?>" class="product-image">
                    </div>
                    <div class="product-info">
                        <span class="category-badge"><?php echo $category; ?></span>
                        <div class="product-name"><?php echo htmlspecialchars($product_name); ?></div>
                        <div class="product-price"><?php echo htmlspecialchars($row['price']); ?></div>
                        
                        <div class="action-buttons">
                            <a href="update.php?id=<?php echo intval($row['id']); ?>" class="btn-edit">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <a href="delete.php?id=<?php echo intval($row['id']); ?>" class="btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                                <i class="fas fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                }else{
                    echo '<div class="empty-message"><i class="fas fa-box-open" style="font-size: 64px; margin-bottom: 20px; display: block;"></i> لا توجد منتجات في هذا القسم</div>';
                }
                ?>
            </div>

        </div>
    </div>

    <a href="index2.php" class="add-product-btn">
        <i class="fas fa-plus"></i> إضافة منتج جديد
    </a>

</body>
</html>