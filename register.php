<?php 
include 'db.php'; 

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if (mysqli_query($conn, $sql)) {
        echo "تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
</head>
<body>
    <h2>إنشاء حساب جديد</h2>
    <form action="register.php" method="POST">
        <label>الاسم الكامل:</label><br>
        <input type="text" name="name" required><br><br>
        
        <label>البريد الإلكتروني:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>كلمة المرور:</label><br>
        <input type="password" name="password" required><br><br>
        
        <input type="submit" name="register" value="تسجيل">
    </form>
    <br>
    <a href="login.php">لديك حساب؟ سجل دخولك هنا</a>
</body>
</html>