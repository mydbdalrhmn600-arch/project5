<?php
include 'config.php';
session_start();

if(isset($_POST['submit'])){
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['id'];
      
      // ✅ التحقق من المستخدم المسؤول (Admin)
      if($email === 'saleh@gmail.com' && $_POST['password'] === '123456'){
         $_SESSION['user_type'] = 'admin';
      }else{
         $_SESSION['user_type'] = 'user';
      }
      
      header('location:index.php');
   }else{
      $message[] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة!';
   }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>تسجيل الدخول</title>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="style.css">
   <style>
      body {
         background: linear-gradient(135deg, #667eea 0%, #764ba2 100%), url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1920');
         background-size: cover;
         background-position: center;
         background-attachment: fixed;
      }
      .form-container {
         background: rgba(255, 255, 255, 0.95);
         border-radius: 20px;
         backdrop-filter: blur(10px);
      }
      .form-container h3 {
         color: #667eea;
         font-weight: 700;
      }
      .box {
         background: #f8f9fa !important;
         border: 2px solid #e9ecef !important;
         border-radius: 10px !important;
         transition: all 0.3s ease;
      }
      .box:focus {
         border-color: #667eea !important;
         box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25) !important;
      }
      .btn {
         background: linear-gradient(45deg, #1ac15c, #0ae6f6) !important;
         border-radius: 25px !important;
         font-weight: 600;
      }
      .btn:hover {
         transform: translateY(-3px);
         box-shadow: 0 10px 20px rgba(26, 193, 92, 0.3);
      }
      .form-container p a {
         color: #667eea !important;
         font-weight: 600;
      }
   </style>
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message" onclick="this.remove();"><i class="fas fa-exclamation-triangle"></i> '.$message.'</div>';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</h3>
      <div style="text-align: center; font-size: 60px; color: #667eea; margin-bottom: 20px;">
         <i class="fas fa-user-circle"></i>
      </div>
      <input type="email" name="email" required placeholder="البريد الإلكتروني" class="box">
      <input type="password" name="password" required placeholder="كلمة المرور" class="box">
      <input type="submit" name="submit" class="btn" value="دخول">
      <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
   </form>

</div>

</body>
</html>