<?php
$servername = "localhost";   // اسم السيرفر
$username   = "root";        // اسم المستخدم الافتراضي في XAMPP
$password   = "";            // كلمة المرور الافتراضية (فاضية)
$dbname     = "3olom_acar";  // اسم قاعدة البيانات بتاعتك

// إنشاء الاتصال
$conn = mysqli_connect($servername, $username, $password, $dbname);

// التحقق من الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// تحديد الترميز لتجنب مشاكل اللغة العربية
mysqli_set_charset($conn, "utf8");
?>
