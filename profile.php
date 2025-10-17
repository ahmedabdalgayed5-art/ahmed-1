<?php
session_start();
include("config.php"); // الاتصال بقاعدة البيانات

// لو المستخدم مش مسجل دخول
if (!isset($_SESSION['user_email'])) {
  header("Location: login.php");
  exit();
}

// جلب بيانات المستخدم من قاعدة البيانات
$email = $_SESSION['user_email'];
$query = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// لو فشل في جلب المستخدم لأي سبب
if (!$user) {
  echo "<p style='color:red; text-align:center;'>❌ لم يتم العثور على بيانات المستخدم.</p>";
  exit;
}

// تحديث البيانات عند الضغط على زر الحفظ
if (isset($_POST['update'])) {
  $phone = $_POST['phone'];
  $city = $_POST['city'];
  $property_type = $_POST['property_type'];
  $projects_count = $_POST['projects_count'];
  $experience = $_POST['experience'];

  $update = "UPDATE users SET 
    phone='$phone', 
    city='$city', 
    property_type='$property_type', 
    projects_count='$projects_count', 
    experience='$experience'
    WHERE email='$email'";
  
  if (mysqli_query($conn, $update)) {
    $success = "✅ تم تحديث بياناتك بنجاح!";
    // جلب البيانات الجديدة بعد التحديث
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
  } else {
    $error = "❌ حدث خطأ أثناء التحديث.";
  }
}
?>



<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الملف الشخصي - علوم عقارية</title>
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Rubik', sans-serif;
      background: #f7f9fc;
      color: #333;
      line-height: 1.7;
    }

    header {
      background: linear-gradient(135deg, #0052D4, #4364F7, #6FB1FC);
      color: #fff;
      text-align: center;
      padding: 40px 20px;
      font-size: 28px;
      font-weight: bold;
      animation: fadeIn 1s ease;
    }

    .profile-container {
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      padding: 40px;
      animation: fadeInUp 0.8s ease;
    }

    .profile-header {
      display: flex;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }

    .profile-header img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #0d6efd;
    }

    .profile-info h2 {
      margin: 0;
      font-size: 22px;
      color: #0d6efd;
    }

    .profile-info p {
      margin: 5px 0;
      color: #555;
    }

    .section {
      margin-top: 35px;
    }

    .section h3 {
      color: #0d6efd;
      border-bottom: 2px solid #0d6efd;
      display: inline-block;
      margin-bottom: 15px;
      font-size: 20px;
    }

    .section input, .section textarea, .section select {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-family: 'Rubik', sans-serif;
      font-size: 15px;
      transition: 0.3s;
    }

    .section input:focus, .section textarea:focus {
      border-color: #0d6efd;
      outline: none;
    }

    .btn-container {
      text-align: center;
      margin-top: 25px;
    }

    button {
      background: #0d6efd;
      color: #fff;
      border: none;
      border-radius: 10px;
      padding: 12px 24px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #094ec7;
    }

    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }

    @keyframes fadeInUp {
      from {opacity: 0; transform: translateY(25px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 768px) {
      .profile-container {
        padding: 25px;
      }
      .profile-header {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>

  <header>الملف الشخصي</header>

  <div class="profile-container">
    <?php if(isset($success)) echo "<p style='color:green; text-align:center;'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>

    <div class="profile-header">
      <img id="profileImage" src="https://www.wpar.net/wp-content/uploads/2021/05/gravater-icon.jpg" alt="صورة العضو">
      <div class="profile-info">
<h2 id="memberName"><?php echo htmlspecialchars($user['name']); ?></h2>
<p id="memberEmail"><?php echo htmlspecialchars($user['email']); ?></p>
<p id="memberPhone"><?php echo htmlspecialchars($user['phone']); ?></p>


      </div>
    </div>

    <div class="section">
      <h3>البيانات العقارية</h3>
<!-- <form method="POST">
  <label>المدينة:</label>
  <input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">

  <label>نوع العقار:</label>
  <input type="text" name="property_type" value="<?php echo htmlspecialchars($user['property_type']); ?>">

  <label>عدد المشاريع:</label>
  <input type="number" name="projects_count" value="<?php echo htmlspecialchars($user['projects_count']); ?>" min="0">

  <label>الخبرة:</label>
  <textarea name="experience" rows="4"><?php echo htmlspecialchars($user['experience']); ?></textarea>

  <label>رقم الهاتف:</label>
  <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>"> -->

  <div class="btn-container">
    <button type="submit" name="update">💾 حفظ التعديلات</button>
  </div>
</form>


    </div>

  </div>

  <!-- <script>
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const inputs = document.querySelectorAll('.section input, .section textarea');

    editBtn.addEventListener('click', () => {
      inputs.forEach(i => i.removeAttribute('readonly'));
      editBtn.style.display = 'none';
      saveBtn.style.display = 'inline-block';
    });

    saveBtn.addEventListener('click', () => {
      inputs.forEach(i => i.setAttribute('readonly', true));
      editBtn.style.display = 'inline-block';
      saveBtn.style.display = 'none';
      alert('✅ تم حفظ التعديلات (Placeholder – اربطها بالداتا بيز لاحقًا)');
    });

    // افتراضياً تكون الحقول للعرض فقط
    inputs.forEach(i => i.setAttribute('readonly', true));
  </script> -->

<div class="btn-container" style="margin-top: 40px;">
  <form action="logout.php" method="post">
    <button type="submit" style="background:#dc3545;">تسجيل الخروج</button>
  </form>
</div>



</body>
</html>
