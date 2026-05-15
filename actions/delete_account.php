<?php
session_start();
include '../config/db.php';

// ১. ইউজার লগইন আছে কি না চেক করুন
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ২. URL-এ ID পাস করা হয়েছে কি না এবং সেটি সংখ্যা (Integer) কি না চেক করুন
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $account_id = intval($_GET['id']);

    /* 
       ৩. সিকিউরিটি চেক (CRITICAL): 
       যাতে একজন ইউজার URL-এর ID পরিবর্তন করে অন্য ইউজারের অ্যাকাউন্ট ডিলিট করতে না পারে।
       এখানে চেক করা হচ্ছে এই অ্যাকাউন্টটি আসলেই লগইন থাকা ইউজারের কি না।
    */
    $check_ownership = $conn->query("SELECT id FROM accounts WHERE id = $account_id AND user_id = $user_id");

    if ($check_ownership->num_rows > 0) {
        
        // ৪. অ্যাকাউন্ট ডিলিট করার কুয়েরি
        $delete_sql = "DELETE FROM accounts WHERE id = $account_id AND user_id = $user_id";
        
        if ($conn->query($delete_sql)) {
            // সফলভাবে ডিলিট হলে মেসেজসহ ড্যাশবোর্ড বা অ্যাকাউন্টস পেজে রিডাইরেক্ট করুন
            header("Location: ../dashboard.php?success=account_deleted");
            exit();
        } else {
            echo "Error deleting account: " . $conn->error;
        }
    } else {
        // যদি অ্যাকাউন্টটি এই ইউজারের না হয় বা অস্তিত্ব না থাকে
        header("Location: ../dashboard.php?error=unauthorized");
        exit();
    }
} else {
    // যদি ID ইনভ্যালিড হয়
    header("Location: ../dashboard.php?error=invalid_id");
    exit();
}
?>