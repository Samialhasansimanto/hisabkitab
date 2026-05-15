<?php
// ১. সেশন শুরু করা
session_start();

// ২. সেশনের সব ভেরিয়েবল মুছে ফেলা
$_SESSION = array();

// ৩. যদি সেশন কুকি থাকে, তবে সেটিও মুছে ফেলা (নিরাপত্তার জন্য ভালো)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// ৪. সেশন পুরোপুরি ধ্বংস করা
session_destroy();

// ৫. লগইন পেজে রিডাইরেক্ট করা
header("Location: login.php");
exit();
?>