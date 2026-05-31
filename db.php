<?php
$conn = mysqli_connect("localhost", "root", "", "news_db");

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>