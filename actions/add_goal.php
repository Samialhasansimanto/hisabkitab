<?php
// সেশন শুরু করা নিশ্চিত করুন (যদি db.php তে না থাকে)
session_start();
include '../config/db.php';

// লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

if (isset($_POST['submit_goal'])) {
    // ডাটা ক্লিনিং (mysqli_real_escape_string সরাসরি ব্যবহার করা ভালো)
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $type = $_POST['type']; 
    $target_amount = !empty($_POST['target_amount']) ? $_POST['target_amount'] : 0;
    $deadline = $_POST['deadline'];

    // Insert Query
    $sql = "INSERT INTO goals_todo (user_id, title, type, target_amount, deadline, status) 
            VALUES ('$uid', '$title', '$type', '$target_amount', '$deadline', 0)";

    if ($conn->query($sql)) {
        echo "<script>alert('Goal/Task Added Successfully!'); window.location='../dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Set Goal - Hisab Kitab</title>
    <style>
        body { background: #f8f9fc; }
        .card { border: none; border-radius: 15px; }
        .card-header { border-radius: 15px 15px 0 0 !important; background: #4e73df; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header py-3">
                    <h5 class="mb-0 font-weight-bold"><i class="fas fa-bullseye"></i> Set New Goal / To-Do</h5>
                </div>
                <div class="card-body p-4">
                    <form action="add_goal.php" method="POST">
                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., Save for Laptop or Pay Rent" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Task Type</label>
                            <select name="type" class="form-control" id="typeSelect" onchange="toggleAmount()">
                                <option value="Goal">Financial Goal (Needs Money)</option>
                                <option value="To-Do">General To-Do (Task Only)</option>
                            </select>
                        </div>

                        <div class="form-group" id="amountField">
                            <label class="font-weight-bold text-dark">Target Amount (৳)</label>
                            <input type="number" step="0.01" name="target_amount" class="form-control" placeholder="0.00">
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold text-dark">Deadline Date</label>
                            <input type="date" name="deadline" class="form-control" required>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="../dashboard.php" class="btn btn-light text-primary">Cancel</a>
                            <button type="submit" name="submit_goal" class="btn btn-primary px-4">
                                <i class="fas fa-save"></i> Save Task
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// JavaScript for interactive UI
function toggleAmount() {
    var type = document.getElementById('typeSelect').value;
    var amountField = document.getElementById('amountField');
    if (type === 'To-Do') {
        amountField.style.opacity = '0.5';
        amountField.querySelector('input').disabled = true;
        amountField.querySelector('input').value = '';
    } else {
        amountField.style.opacity = '1';
        amountField.querySelector('input').disabled = false;
    }
}
</script>
</body>
</html>