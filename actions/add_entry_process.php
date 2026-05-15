<?php
session_start();
error_reporting(E_ALL); // এরর দেখার জন্য
ini_set('display_errors', 1);
include '../config/db.php';

// ইউজার লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add_entry'])) {
    $user_id = $_SESSION['user_id'];
    
    // ফর্ম থেকে আসা ডাটা (HTML input name গুলোর সাথে মিলিয়ে নিন)
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $type = mysqli_real_escape_string($conn, $_POST['type']); // Income বা Expense
    $account_id = mysqli_real_escape_string($conn, $_POST['account_id']); // ড্রপডাউন থেকে আসা ID
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // ১. ট্রানজেকশন রেকর্ড সেভ করা
    $sql = "INSERT INTO transactions (user_id, account_id, type, amount, category, date, description) 
            VALUES ('$user_id', '$account_id', '$type', '$amount', '$category', '$date', '$description')";

    if ($conn->query($sql)) {
        
        // ২. নির্দিষ্ট অ্যাকাউন্টের ব্যালেন্স আপডেট করা
        if ($type == 'Income') {
            $update_balance = "UPDATE accounts SET balance = balance + $amount WHERE id = $account_id AND user_id = $user_id";
        } else {
            $update_balance = "UPDATE accounts SET balance = balance - $amount WHERE id = $account_id AND user_id = $user_id";
        }

        if ($conn->query($update_balance)) {
            // সফল হলে ড্যাশবোর্ডে ফেরত যাবে
            header("Location: ../dashboard.php?success=1");
            exit();
        } else {
            die("Balance Update Error: " . $conn->error);
        }
    } else {
        die("Transaction Insert Error: " . $conn->error);
    }
} else {
    // যদি সরাসরি এই লিংকে কেউ আসে
    header("Location: ../dashboard.php");
    exit();
}
?>