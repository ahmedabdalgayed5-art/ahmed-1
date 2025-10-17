<?php
include("config.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $email = $_POST["email"];
  $password = $_POST["password"];

  // نتحقق من وجود المستخدم
  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // نتحقق من كلمة المرور
    if (password_verify($password, $row["password"])) {
      $_SESSION["user_id"] = $row["id"];
      $_SESSION["user_name"] = $row["name"];
      $_SESSION["user_email"] = $row["email"];
      $_SESSION["user_phone"] = $row["phone"];

      header("Location: profile.php");
      exit;
    } else {
      echo "<p style='color:red; text-align:center;'>كلمة المرور غير صحيحة!</p>";
    }

  } else {
    echo "<p style='color:red; text-align:center;'>هذا البريد غير مسجل!</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول - علوم عقارية</title>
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
    .left-side {
      flex: 1;
      height: 100vh;
      position: relative;
      overflow: hidden;
    }

    .left-side img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      display: block;
    }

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
      background: #fff;
      padding: 40px;
    }

    .login-container {
      width: 100%;
      max-width: 400px;
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      animation: fadeIn 1s ease;
    }

    .login-container h1 {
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

    .links {
      text-align: center;
      margin-top: 18px;
      font-size: 15px;
      color: #555;
    }

    .links a {
      color: #0d6efd;
      text-decoration: none;
      font-weight: 600;
    }

    .links a:hover {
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
      .login-container {
        box-shadow: none;
      }
    }
  </style>
</head>
<body>

  <!-- الجزء الأيسر (صورة) -->
  <div class="left-side">
    <img src="https://liveloveuae.com/wp-content/uploads/2025/01/200310023921-dubai-buildings-skyline-scaled.jpg" alt="صورة عقار">
  </div>

  <!-- الجزء الأيمن (فورم تسجيل الدخول) -->
  <div class="right-side">
    <div class="login-container">
      <h1>تسجيل الدخول</h1>
      <form method="POST" action="" id="loginForm">
  <label for="email">البريد الإلكتروني</label>
  <input type="email" id="email" name="email" placeholder="example@mail.com" required>

  <label for="password">كلمة المرور</label>
  <input type="password" id="password" name="password" placeholder="••••••••" required>

  <button type="submit">تسجيل الدخول</button>
</form>


      <div class="links">
        <p><a href="#">نسيت كلمة المرور؟</a></p>
        <a href="signup.php">أنشئ حساب جديد</a>
      </div>
    </div>
  </div>

  <!-- <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      alert('✅ تم إرسال بيانات تسجيل الدخول (Placeholder – اربطه بالداتا بيز لاحقًا)');
      this.reset();
    });
  </script> -->





</body>
</html>
