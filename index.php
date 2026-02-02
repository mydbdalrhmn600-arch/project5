<?php
include 'config.php';
session_start();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if(!isset($user_id)){
   header('location:login.php');
   exit();
};

if(isset($_GET['logout'])){
   unset($_SESSION['user_id']);
   unset($_SESSION['user_type']);
   session_destroy();
   header('location:login.php');
   exit();
};

// ✅ للمستخدم العادي فقط - إضافة للسلة
if(isset($_SESSION['user_type']) && $_SESSION['user_type'] !== 'admin'){
   if(isset($_POST['add_to_cart'])){
      $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
      $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
      $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);
      $product_quantity = intval($_POST['product_quantity']);

      $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

      if(mysqli_num_rows($select_cart) > 0){
         $message[] = 'المنتج أضيف بالفعل إلى عربة التسوق!';
      }else{
         mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, image, quantity) VALUES('$user_id', '$product_name', '$product_price', '$product_image', '$product_quantity')") or die('query failed');
         $message[] = 'تم إضافة المنتج إلى عربة التسوق!';
      }
   };

   if(isset($_POST['update_cart'])){
      $update_quantity = intval($_POST['cart_quantity']);
      $update_id = intval($_POST['cart_id']);
      mysqli_query($conn, "UPDATE `cart` SET quantity = '$update_quantity' WHERE id = '$update_id'") or die('query failed');
      $message[] = 'تم تحديث الكمية بنجاح!';
   }

   if(isset($_GET['remove'])){
      $remove_id = intval($_GET['remove']);
      mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'") or die('query failed');
      header('location:index.php');
      exit();
   }
     
   if(isset($_GET['delete_all'])){
      mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
      header('location:index.php');
      exit();
   }
}

// ✅ للأدمن - حذف طلب محدد
if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'){
   if(isset($_GET['admin_remove'])){
      $remove_id = intval($_GET['admin_remove']);
      mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'") or die('query failed');
      $message[] = 'تم حذف الطلب بنجاح!';
      header('location:index.php');
      exit();
   }
   
   // ✅ للأدمن - حذف جميع الطلبات
   if(isset($_GET['admin_delete_all'])){
      mysqli_query($conn, "DELETE FROM `cart`") or die('query failed');
      $message[] = 'تم حذف جميع الطلبات بنجاح!';
      header('location:index.php');
      exit();
   }
}

// ✅ الأقسام الجديدة (5 فقط)
$sidebar_categories = array(
    'أطقم رياضية' => 'fa-tshirt',
    'أحذية رياضية' => 'fa-shoe-prints',
    'كرة القدم' => 'fa-futbol',
    'زجاجات مياه' => 'fa-tint',
    'تيشرتات رياضية' => 'fa-user-tie'
);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>المتجر الرياضي | عربة التسوق</title>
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
      
      .message {
         position: sticky;
         top: 0;
         padding: 15px;
         background: linear-gradient(45deg, #1ac15c, #0ae6f6);
         color: white;
         text-align: center;
         font-weight: 600;
         z-index: 1000;
         border-radius: 10px;
         margin-bottom: 20px;
      }
      
      .user-profile {
         background: rgba(255, 255, 255, 0.95);
         border-radius: 15px;
         padding: 20px;
         margin-bottom: 20px;
         text-align: center;
         box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      }
      
      .user-profile p { font-size: 18px; margin-bottom: 10px; }
      .user-profile span { color: #e74c3c; font-weight: 700; }
      
      .btn, .delete-btn, .option-btn {
         display: inline-block;
         padding: 10px 25px;
         cursor: pointer;
         font-size: 15px;
         color: white;
         border-radius: 25px;
         font-weight: 600;
         transition: all 0.3s ease;
         border: none;
         text-decoration: none;
      }
      
      .btn { background: linear-gradient(45deg, #1ac15c, #0ae6f6); }
      .delete-btn { background: linear-gradient(45deg, #e74c3c, #c0392b); }
      .option-btn { background: linear-gradient(45deg, #3498db, #2980b9); }
      
      .admin-panel-btn {
         background: linear-gradient(45deg, #667eea, #764ba2) !important;
         position: fixed;
         top: 20px;
         left: 20px;
         z-index: 1000;
         padding: 12px 20px;
         font-size: 14px;
      }
      
      .heading {
         text-align: center;
         margin: 30px 0;
         font-size: 28px;
         color: white;
         text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
         font-weight: 700;
      }
      
      .products-grid {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
         gap: 25px;
         margin-bottom: 40px;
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
      
      /* ✅ تنسيق الصور الجديد - واضحة وكاملة */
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
         object-fit: contain; /* ✅ تظهر الصورة كاملة دون قص */
         padding: 10px;
         transition: transform 0.3s ease;
      }
      
      .product-card:hover .product-image {
         transform: scale(1.05); /* ✅ تأثير تكبير بسيط عند المرور */
      }
      
      .product-info {
         padding: 20px;
         text-align: center;
         flex: 1;
         display: flex;
         flex-direction: column;
         justify-content: space-between;
      }
      
      .category-badge {
         background: linear-gradient(45deg, #667eea, #764ba2);
         color: white;
         padding: 5px 15px;
         border-radius: 20px;
         font-size: 12px;
         display: inline-block;
         margin-bottom: 10px;
      }
      
      .product-name {
         font-size: 18px;
         font-weight: 700;
         color: #333;
         margin: 10px 0;
         min-height: 50px;
         display: flex;
         align-items: center;
         justify-content: center;
      }
      
      .product-price {
         background: linear-gradient(45deg, #f39c12, #e67e22);
         color: white;
         padding: 8px 25px;
         border-radius: 25px;
         font-weight: 700;
         display: inline-block;
         margin: 10px 0;
         font-size: 20px;
      }
      
      .quantity-selector {
         display: flex;
         align-items: center;
         justify-content: center;
         gap: 10px;
         margin: 15px 0;
      }
      
      .quantity-selector input {
         width: 70px;
         padding: 10px;
         border-radius: 10px;
         border: 2px solid #ddd;
         text-align: center;
         font-weight: 600;
         font-size: 16px;
      }
      
      .cart-section {
         background: rgba(255, 255, 255, 0.95);
         border-radius: 20px;
         padding: 30px;
         box-shadow: 0 10px 30px rgba(0,0,0,0.1);
         margin-top: 40px;
      }
      
      .cart-table {
         width: 100%;
         border-collapse: collapse;
         margin-top: 20px;
      }
      
      .cart-table th {
         background: linear-gradient(45deg, #2a5298, #1e3c72);
         color: white;
         padding: 15px;
         font-weight: 600;
      }
      
      .cart-table td {
         padding: 15px;
         text-align: center;
         border-bottom: 1px solid #eee;
         vertical-align: middle;
      }
      
      /* ✅ صور العربة - واضحة وكاملة */
      .cart-image-container {
         width: 100px;
         height: 100px;
         background: #f8f9fa;
         border-radius: 10px;
         display: flex;
         align-items: center;
         justify-content: center;
         margin: 0 auto;
         overflow: hidden;
      }
      
      .cart-table img {
         width: 100%;
         height: 100%;
         object-fit: contain; /* ✅ صورة كاملة دون قص */
         padding: 5px;
      }
      
      .category-tag {
         background: linear-gradient(45deg, #667eea, #764ba2);
         color: white;
         padding: 5px 12px;
         border-radius: 15px;
         font-size: 13px;
         font-weight: 600;
      }
      
      .table-bottom {
         background: #f8f9fa;
         font-weight: 700;
      }
      
      .disabled {
         pointer-events: none;
         opacity: 0.5;
      }
      
      /* ✅ تنسيق خاص لعرض المستخدم في جدول الأدمن */
      .user-tag {
         background: linear-gradient(45deg, #e74c3c, #c0392b);
         color: white;
         padding: 5px 12px;
         border-radius: 15px;
         font-size: 13px;
         font-weight: 600;
         display: inline-block;
      }
      
      .admin-badge {
         background: linear-gradient(45deg, #f39c12, #e67e22);
         color: white;
         padding: 5px 15px;
         border-radius: 20px;
         font-size: 14px;
         font-weight: 700;
         display: inline-block;
         margin-bottom: 10px;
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
   
<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message" onclick="this.remove();"><i class="fas fa-info-circle"></i> '.$msg.'</div>';
   }
}
?>

<?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
<a href="index2.php" class="btn admin-panel-btn">
   <i class="fas fa-cog"></i> لوحة التحكم
</a>
<?php endif; ?>

<div class="main-layout">

   <aside class="sidebar">
      <h3><i class="fas fa-list-ul"></i> أقسام المتجر</h3>
      <ul class="category-list">
         <li>
            <a href="index.php" class="<?php echo !isset($_GET['cat']) ? 'active' : ''; ?>">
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
      
      <div class="user-profile">
         <?php
            $select_user = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$user_id'") or die('query failed');
            $fetch_user = mysqli_fetch_assoc($select_user);
         ?>
         <p><i class="fas fa-user-circle"></i> المستخدم الحالي : <span><?php echo htmlspecialchars($fetch_user['name']); ?></span></p>
         
         <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
            <span class="admin-badge"><i class="fas fa-crown"></i> مدير النظام</span>
         <?php endif; ?>
         
         <div style="display: flex; justify-content: center; gap: 10px; margin-top: 10px;">
            <a href="index.php?logout=<?php echo $user_id; ?>" onclick="return confirm('هل أنت متأكد أنك تريد تسجيل الخروج؟');" class="delete-btn">
               <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </a>
         </div>
      </div>

      <h1 class="heading">
         <i class="fas fa-star"></i> 
         <?php 
         if(isset($_GET['cat'])){
            echo 'منتجات ' . htmlspecialchars(urldecode($_GET['cat']));
         }else{
            echo 'جميع المنتجات الرياضية';
         }
         ?>
      </h1>

      <div class="products-grid">
         <?php
         $query = "SELECT * FROM products";
         if(isset($_GET['cat'])){
            $selected_cat = mysqli_real_escape_string($conn, urldecode($_GET['cat']));
            $query .= " WHERE name LIKE '$selected_cat|%'";
         }
         $query .= " ORDER BY id DESC";
         
         $result = mysqli_query($conn, $query);
         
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
         <form method="post" class="product-card">
            <!-- ✅ حاوية الصورة الجديدة -->
            <div class="product-image-container">
               <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($product_name); ?>" class="product-image">
            </div>
            <div class="product-info">
               <span class="category-badge"><?php echo $category; ?></span>
               <div class="product-name"><?php echo htmlspecialchars($product_name); ?></div>
               <div class="product-price"><?php echo htmlspecialchars($row['price']); ?></div>
               
               <?php if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin'): ?>
               <!-- ✅ زر الإضافة للسلة يظهر فقط للمستخدمين العاديين -->
               <div class="quantity-selector">
                  <span>الكمية:</span>
                  <input type="number" min="1" name="product_quantity" value="1">
               </div>
               
               <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($row['image']); ?>">
               <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($full_name); ?>">
               <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($row['price']); ?>">
               
               <button type="submit" name="add_to_cart" class="btn" style="width: 100%; border: none; cursor: pointer;">
                  <i class="fas fa-cart-plus"></i> أضف إلى السلة
               </button>
               <?php else: ?>
               <!-- ✅ للأدمن: رسالة توضيحية -->
               <div style="background: #f8f9fa; padding: 10px; border-radius: 10px; color: #666; font-size: 14px; margin-top: 10px;">
                  <i class="fas fa-info-circle"></i> أنت في وضع المدير
               </div>
               <?php endif; ?>
            </div>
         </form>
         <?php } ?>
      </div>

      <!-- ✅ قسم السلة / طلبات المستخدمين -->
      <div class="cart-section">
         
         <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin'): ?>
            <!-- ✅ عرض جميع الطلبات للأدمن -->
            <h2 style="text-align: center; color: #2a5298; margin-bottom: 20px;">
               <i class="fas fa-clipboard-list"></i> جميع طلبات المستخدمين
            </h2>
            
            <table class="cart-table">
               <thead>
                  <tr>
                     <th>الصورة</th>
                     <th>المستخدم</th>
                     <th>القسم</th>
                     <th>المنتج</th>
                     <th>السعر</th>
                     <th>العدد</th>
                     <th>الإجمالي</th>
                     <th>حذف</th>
                  </tr>
               </thead>
               <tbody>
               <?php
                  // ✅ جلب جميع عناصر السلة مع أسماء المستخدمين
                  $all_cart_query = mysqli_query($conn, "SELECT c.*, u.name as user_name, u.email as user_email 
                                                         FROM `cart` c 
                                                         JOIN `users` u ON c.user_id = u.id 
                                                         ORDER BY c.id DESC") or die('query failed');
                  $grand_total = 0;
                  
                  if(mysqli_num_rows($all_cart_query) > 0){
                     while($fetch_cart = mysqli_fetch_assoc($all_cart_query)){
                        $cart_full_name = $fetch_cart['name'];
                        $name_parts = explode("|", $cart_full_name);
                        
                        if(count($name_parts) == 2){
                           $cart_category = $name_parts[0];
                           $cart_product_name = $name_parts[1];
                        }else{
                           $cart_category = "غير مصنف";
                           $cart_product_name = $cart_full_name;
                        }
               ?>
                  <tr>
                     <td>
                        <div class="cart-image-container">
                           <img src="<?php echo htmlspecialchars($fetch_cart['image']); ?>" alt="">
                        </div>
                     </td>
                     <td>
                        <span class="user-tag">
                           <i class="fas fa-user"></i> <?php echo htmlspecialchars($fetch_cart['user_name']); ?>
                        </span>
                        <br>
                        <small style="color: #666; font-size: 12px;"><?php echo htmlspecialchars($fetch_cart['user_email']); ?></small>
                     </td>
                     <td><span class="category-tag"><?php echo htmlspecialchars($cart_category); ?></span></td>
                     <td style="font-weight: 600;"><?php echo htmlspecialchars($cart_product_name); ?></td>
                     <td style="color: #e74c3c; font-weight: 600;"><?php echo htmlspecialchars($fetch_cart['price']); ?>$</td>
                     <td><?php echo $fetch_cart['quantity']; ?></td>
                     <td style="font-weight: 700; color: #1ac15c; font-size: 18px;"><?php echo $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>$</td>
                     <td>
                        <a href="index.php?admin_remove=<?php echo $fetch_cart['id']; ?>" class="delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا الطلب؟');">
                           <i class="fas fa-trash"></i>
                        </a>
                     </td>
                  </tr>
               <?php
                     $grand_total += $sub_total;
                     }
                  }else{
                     echo '<tr><td colspan="8" style="padding: 50px; text-align: center; color: #666; font-size: 18px;"><i class="fas fa-shopping-basket" style="font-size: 48px; color: #ddd; display: block; margin-bottom: 15px;"></i> لا توجد طلبات حالياً</td></tr>';
                  }
               ?>
                  <tr class="table-bottom">
                     <td colspan="6" style="font-size: 20px; text-align: left; padding-left: 30px;">إجمالي جميع الطلبات :</td>
                     <td style="font-size: 24px; color: #e74c3c; font-weight: 700;"><?php echo $grand_total; ?>$</td>
                     <td>
                        <a href="index.php?admin_delete_all" onclick="return confirm('هل أنت متأكد من حذف جميع الطلبات؟');" class="delete-btn <?php echo ($grand_total > 0)?'':'disabled'; ?>">
                           <i class="fas fa-times-circle"></i> حذف الكل
                        </a>
                     </td>
                  </tr>
               </tbody>
            </table>

         <?php else: ?>
            <!-- ✅ عرض سلة المستخدم العادي -->
            <h2 style="text-align: center; color: #2a5298; margin-bottom: 20px;">
               <i class="fas fa-shopping-cart"></i> عربة التسوق
            </h2>
            
            <table class="cart-table">
               <thead>
                  <tr>
                     <th>الصورة</th>
                     <th>القسم</th>
                     <th>المنتج</th>
                     <th>السعر</th>
                     <th>العدد</th>
                     <th>الإجمالي</th>
                     <th>حذف</th>
                  </tr>
               </thead>
               <tbody>
               <?php
                  $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                  $grand_total = 0;
                  
                  if(mysqli_num_rows($cart_query) > 0){
                     while($fetch_cart = mysqli_fetch_assoc($cart_query)){
                        $cart_full_name = $fetch_cart['name'];
                        $name_parts = explode("|", $cart_full_name);
                        
                        if(count($name_parts) == 2){
                           $cart_category = $name_parts[0];
                           $cart_product_name = $name_parts[1];
                        }else{
                           $cart_category = "غير مصنف";
                           $cart_product_name = $cart_full_name;
                        }
               ?>
                  <tr>
                     <!-- ✅ حاوية صورة العربة -->
                     <td>
                        <div class="cart-image-container">
                           <img src="<?php echo htmlspecialchars($fetch_cart['image']); ?>" alt="">
                        </div>
                     </td>
                     <td><span class="category-tag"><?php echo htmlspecialchars($cart_category); ?></span></td>
                     <td style="font-weight: 600;"><?php echo htmlspecialchars($cart_product_name); ?></td>
                     <td style="color: #e74c3c; font-weight: 600;"><?php echo htmlspecialchars($fetch_cart['price']); ?>$</td>
                     <td>
                        <form action="" method="post" style="display: flex; align-items: center; justify-content: center; gap: 5px;">
                           <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
                           <input type="number" min="1" name="cart_quantity" value="<?php echo $fetch_cart['quantity']; ?>" style="width: 60px; padding: 8px; border-radius: 8px; border: 2px solid #ddd; text-align: center;">
                           <button type="submit" name="update_cart" class="option-btn" style="padding: 8px 12px;">
                              <i class="fas fa-sync-alt"></i>
                           </button>
                        </form>
                     </td>
                     <td style="font-weight: 700; color: #1ac15c; font-size: 18px;"><?php echo $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>$</td>
                     <td>
                        <a href="index.php?remove=<?php echo $fetch_cart['id']; ?>" class="delete-btn" onclick="return confirm('إزالة العنصر من سلة التسوق؟');">
                           <i class="fas fa-trash"></i>
                        </a>
                     </td>
                  </tr>
               <?php
                     $grand_total += $sub_total;
                     }
                  }else{
                     echo '<tr><td colspan="7" style="padding: 50px; text-align: center; color: #666; font-size: 18px;"><i class="fas fa-shopping-basket" style="font-size: 48px; color: #ddd; display: block; margin-bottom: 15px;"></i> العربة فارغة</td></tr>';
                  }
               ?>
                  <tr class="table-bottom">
                     <td colspan="5" style="font-size: 20px; text-align: left; padding-left: 30px;">المبلغ الإجمالي :</td>
                     <td style="font-size: 24px; color: #e74c3c; font-weight: 700;"><?php echo $grand_total; ?>$</td>
                     <td>
                        <a href="index.php?delete_all" onclick="return confirm('حذف كل المنتجات من العربة؟');" class="delete-btn <?php echo ($grand_total > 1)?'':'disabled'; ?>">
                           <i class="fas fa-times-circle"></i> حذف الكل
                        </a>
                     </td>
                  </tr>
               </tbody>
            </table>
         <?php endif; ?>
      </div>

   </div>
</div>

</body>
</html>