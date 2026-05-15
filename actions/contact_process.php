<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ডাটা রিসিভ এবং স্যানিটাইজ করা
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // খালি ডাটা চেক করা
    if (empty($name) || empty($email) || empty($message)) {
        echo "<script>alert('Please fill all fields!'); window.history.back();</script>";
        exit();
    }

    // ডাটাবেসে ইনসার্ট করা
    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql)) {
        // সফল হলে একটি সুন্দর এলার্ট দিয়ে হোম পেজে পাঠিয়ে দিবে
        echo "<script>
                alert('Thank you, $name! Your message has been sent successfully. Vision Coders will contact you soon.');
                window.location.href = '../index.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    // সরাসরি ফাইল এক্সেস করলে হোম পেজে পাঠিয়ে দিবে
    header("Location: ../index.php");
    exit();
}
?>