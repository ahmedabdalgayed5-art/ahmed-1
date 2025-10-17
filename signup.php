<?php
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $conn = new mysqli("localhost", "root", "", "3olom_acar");
}
  if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
  }


$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$phone = $_POST["phone"] ?? "";
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";



  // $name = $_POST["name"];
  // $email = $_POST["email"];
  // $phone = $_POST["phone"];
  // $password = $_POST["password"];
  // $confirm_password = $_POST["confirm_password"];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if ($password !== $confirm_password) {
    echo "<p style='color:red; text-align:center;'>كلمتا المرور غير متطابقتين!</p>";
  } else {
    // تجهيـز الباسورد و الـ prepared statement
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

    if ($stmt->execute()) {
      // بدء الجلسة وتخزين حالة الدخول واسم المستخدم
      if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
      }
      $_SESSION['logged_in'] = true;
      $_SESSION['user_name'] = $name;

      // طباعة رسالة ترحيب آمنة (هتظهر بدل التحويل الفوري)
      $safe_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
      echo "<div style='text-align:center; margin-top:40px; font-family: Arial, sans-serif;'>";
      echo "<h2>أهلاً يا {$safe_name}! 🎉</h2>";
      echo "<p>تم إنشاء حسابك بنجاح. سيتم تحويلك للصفحة الرئيسية خلال 4 ثواني...</p>";
      echo "</div>";

      // تحويل بالـ JavaScript بعد 4 ثواني (4000 ملّي)
      echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 4000);</script>";

      // نغلق الستيتمنت والاتصال وبعدين نوقف السكربت
      $stmt->close();
      $conn->close();
      exit();
    } else {
      echo "<p style='color:red; text-align:center;'>حدث خطأ: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8') . "</p>";
      $stmt->close();
    }
  }

  $conn->close();
}



?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل حساب جديد - علوم عقارية</title>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Rubik', sans-serif;
      background: #f8f9fb;
      height: 100vh;
      display: flex;
    }

    /* القسم الأيسر (الصورة) */
    /* .left-side {
      flex: 1;
      background: url('https://images.unsplash.com/photo-1582407947304-5c9d3f0a71f0?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
      position: relative;
    }

    .left-side::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 82, 212, 0.5);
    } */




    .left-side {
  flex: 1;
  height: 100vh; /* بطول الشاشة بالكامل */
  position: relative;
  overflow: hidden;
}

.left-side img {
  width: 100%;
  height: 100%;
 object-fit: cover; /* عشان الصورة تملأ المساحة بدون تشويه */
  object-position: center; /* تتمركز في النص */
  display: block;
}

/* التدرج فوق الصورة */
.left-side::after {
  content: "";
  position: absolute;
  inset: 0;
 
}






    
 


    /* القسم الأيمن (الفورم) */
    .right-side {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
      background: #fff;
    }

    .register-container {
      width: 100%;
      max-width: 420px;
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      animation: fadeIn 1s ease;
    }

    .register-container h1 {
      text-align: center;
      color: #0d6efd;
      margin-bottom: 30px;
      font-size: 28px;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      color: #333;
      margin-bottom: 6px;
      text-align: right;
    }

    input {
      padding: 12px;
      margin-bottom: 16px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-family: 'Rubik', sans-serif;
      font-size: 15px;
      transition: border-color 0.3s ease;
    }

    input:focus {
      border-color: #0d6efd;
      outline: none;
    }

    button {
      background: #0d6efd;
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 14px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #094ec7;
    }

    .login-link {
      text-align: center;
      margin-top: 18px;
      font-size: 15px;
      color: #555;
    }

    .login-link a {
      color: #0d6efd;
      text-decoration: none;
      font-weight: 600;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* موبايل */
    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      .left-side {
        height: 200px;
        flex: none;
      }
      .right-side {
        flex: none;
        padding: 20px;
      }
      .register-container {
        box-shadow: none;
      }
    }
  </style>
</head>
<body>

  <!-- الجزء الأيسر (صورة) -->
<div class="left-side"><img src="https://ar.timeoutdubai.com/cloud/timeoutdubaiarabic/2023/08/15/Burj-Khalifa.jpg" alt=""></div>

  <!-- الجزء الأيمن (الفورم) -->
<div class="right-side">
  <div class="register-container">
    <h1>تسجيل حساب جديد</h1>

    <form id="registerForm" method="POST" action="">
      <label for="fullname">الاسم الكامل</label>
      <input type="text" id="fullname" name="name" placeholder="اكتب اسمك هنا" required>

      <label for="email">البريد الإلكتروني</label>
      <input type="email" id="email" name="email" placeholder="example@mail.com" required>

      <label for="phone">رقم الهاتف</label>
      <input type="tel" id="phone" name="phone" placeholder="05xxxxxxxx">

      <label for="password">كلمة المرور</label>
      <input type="password" id="password" name="password" placeholder="••••••••" required>

      <label for="confirm-password">تأكيد كلمة المرور</label>
      <input type="password" id="confirm-password" name="confirm_password" placeholder="••••••••" required>

      <button type="submit">إنشاء الحساب</button>
    </form>

    <div class="login-link">
      <p>عندك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
    </div>
  </div>
</div>

<!-- 
  <script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      e.preventDefault();
      alert('✅ تم إرسال بيانات التسجيل بنجاح (Placeholder – اربطها بالداتا بيز لاحقًا)');
      this.reset();
    });
  </script> -->






</body>
</html>
