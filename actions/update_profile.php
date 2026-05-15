<?php
session_start();
include '../config/db.php';

// ইউজার লগইন না থাকলে লগইন পেজে পাঠিয়ে দেবে
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ফর্ম সাবমিট হয়েছে কি না চেক করা
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // ফর্ম থেকে আসা ডেটা স্যানিটাইজ করা
    $name = mysqli_real_escape_string($conn, $_POST['username']); 
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $profession = mysqli_real_escape_string($conn, $_POST['profession']); 

    // ডাটাবেসের কলাম full_name অনুযায়ী কুয়েরি [cite: User Summary]
    $sql = "UPDATE users SET full_name = '$name', email = '$email', profession = '$profession' WHERE id = $user_id";

    if ($conn->query($sql)) {
        // প্রোফাইল আপডেট সফল হলে সেশন আপডেট [cite: User Summary]
        $_SESSION['username'] = $name; 
        $_SESSION['profession'] = $profession; // সেশনে প্রফেশন সেভ [cite: User Summary]

        // সফল হওয়ার পর অ্যালার্ট ও ড্যাশবোর্ডে রিডাইরেক্ট
        echo "<script>alert('Profile Updated Successfully!'); window.location='../dashboard.php';</script>";
        exit();
    } else {
        echo "Error updating profile: " . $conn->error;
    }
} else {
    header("Location: ../dashboard.php");
    exit();
}
?>