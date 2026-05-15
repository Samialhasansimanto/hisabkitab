<?php
session_start();
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $content = mysqli_real_escape_string($conn, $_POST['note_content']);

    if (!empty($content)) {
        $sql = "INSERT INTO notes (user_id, content) VALUES ('$uid', '$content')";
        if($conn->query($sql)) {
            header("Location: ../notes.php?status=success");
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        header("Location: ../notes.php?status=empty");
    }
    exit();
}
?>