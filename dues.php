<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); // কোনো ভুল থাকলে সাদা স্ক্রিন না দেখিয়ে এরর দেখাবে
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// ১. URL থেকে টাইপ নেওয়া এবং ফরম্যাট করা
$type_raw = isset($_GET['type']) ? $_GET['type'] : 'to_receive';

// ডাটাবেসের "To Pay" বা "To Receive" এর সাথে মেলাতে কনভার্ট করা
if ($type_raw == 'to_pay') {
    $type_filter = "To Pay";
    $page_title = "Dena (Liabilities)";
} else {
    $type_filter = "To Receive";
    $page_title = "Paona (Assets)";
}

// ২. SQL Query (সঠিক টাইপ এবং স্পেস হ্যান্ডেল করা)
$sql = "SELECT t.*, a.account_name 
        FROM transactions t 
        JOIN accounts a ON t.account_id = a.id 
        WHERE t.user_id = $uid AND t.type = '$type_filter' 
        ORDER BY t.date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title><?php echo $page_title; ?> - Hisab Kitab</title>
    <style>
        body { background-color: #f8f9fc; }
        .header-bg { background: #4e73df; color: white; padding: 20px 0; margin-bottom: 30px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="header-bg shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-money-bill-wave mr-2"></i> <?php echo $page_title; ?> History</h4>
        <a href="dashboard.php" class="btn btn-light btn-sm shadow-sm">Back to Dashboard</a>
    </div>
</div>

<div class="container">
    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Account</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d M, Y', strtotime($row['date'])); ?></td>
                                <td><strong><?php echo $row['category']; ?></strong></td>
                                <td><span class="badge badge-light border"><?php echo $row['account_name']; ?></span></td>
                                <td class="font-weight-bold">৳<?php echo number_format($row['amount'], 2); ?></td>
                                <td>
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Paid</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <a href="actions/pay_due.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-success btn-sm" onclick="return confirm('Mark as Paid?')">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="actions/delete_transaction.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No <?php echo $type_filter; ?> records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>