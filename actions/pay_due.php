<?php
session_start();
include '../config/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $uid = $_SESSION['user_id'];

    // ১. Transaction status 'Paid' kora
    $update = $conn->query("UPDATE transactions SET status = 'Paid' WHERE id = $id AND user_id = $uid");

    if ($update) {
        header("Location: ../dues.php?success=paid");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>