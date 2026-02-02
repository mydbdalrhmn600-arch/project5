<?php
include 'config.php';

if(isset($_POST['submit'])){
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

   $select = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $message[] = 'المستخدم موجود بالفعل!';
   }else{
      if($_POST['password'] != $_POST['cpassword']){
         $message[] = 'كلمتا المرور غير متطابقتين!';
      }else{
         mysqli_query($conn, "INSERT INTO `users`(name, email, password) VALUES('$name', '$email', '$pass')") or die('query failed');
         $message[] = 'تم التسجيل بنجاح! جاري التوجه لتسجيل الدخول...';
         header('refresh:2; url=login.php');
      }
   }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>إنشاء حساب</title>
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="style.css">
   <style>
      body {
         background: linear-gradient(135deg, #fa709a 0%, #fee140 100%), url('https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1920');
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
         color: #fa709a;
         font-weight: 700;
      }
      .box {
         background: #f8f9fa !important;
         border: 2px solid #e9ecef !important;
         border-radius: 10px !important;
         transition: all 0.3s ease;
      }
      .box:focus {
         border-color: #fa709a !important;
         box-shadow: 0 0 0 0.2rem rgba(250, 112, 154, 0.25) !important;
      }
      .btn {
         background: linear-gradient(45deg, #fa709a, #fee140) !important;
         border-radius: 25px !important;
         font-weight: 600;
         color: #333 !important;
      }
      .btn:hover {
         transform: translateY(-3px);
         box-shadow: 0 10px 20px rgba(250, 112, 154, 0.3);
      }
      .form-container p a {
         color: #fa709a !important;
         font-weight: 600;
      }
   </style>
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message" onclick="this.remove();"><i class="fas fa-info-circle"></i> '.$message.'</div>';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3><i class="fas fa-user-plus"></i> إنشاء حساب جديد</h3>
      <div style="text-align: center; font-size: 60px; color: #fa709a; margin-bottom: 20px;">
         <i class="fas fa-user-circle"></i>
      </div>
      <input type="text" name="name" required placeholder="اسم المستخدم" class="box">
      <input type="email" name="email" required placeholder="البريد الإلكتروني" class="box">
      <input type="password" name="password" required placeholder="كلمة المرور" class="box">
      <input type="password" name="cpassword" required placeholder="تأكيد كلمة المرور" class="box">
      <input type="submit" name="submit" class="btn" value="تسجيل حساب">
      <p>لديك حساب بالفعل؟ <a href="login.php">تسجيل دخول</a></p>
   </form>

</div>

</body>
</html>