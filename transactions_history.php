<?php
session_start();
include 'config/db.php';

// ইউজার লগইন চেক
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// সব ট্রানজ্যাকশন ফেচ করা (অ্যাকাউন্টের নামসহ)
$sql = "SELECT t.*, a.account_name 
        FROM transactions t 
        JOIN accounts a ON t.account_id = a.id 
        WHERE t.user_id = $uid 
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
    <title>Transaction History - Hisab Kitab</title>
    <style>
        body { background-color: #f8f9fc; font-family: 'Poppins', sans-serif; }
        .sidebar-brand { background: #4e73df; color: white; padding: 20px; text-align: center; font-weight: bold; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table thead { background: #f1f3f9; }
        .text-income { color: #1cc88a; }
        .text-expense { color: #e74a3b; }
        .text-due { color: #f6c23e; }
        .btn-back { border-radius: 50px; padding: 5px 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold text-primary" href="dashboard.php">
            <i class="fas fa-wallet mr-2"></i>Hisab Kitab
        </a>
        <div class="ml-auto">
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm btn-back">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h4 mb-0 text-gray-800">Financial Transaction History</h1>
        <button onclick="window.print()" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </button>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Account</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('d M, Y', strtotime($row['date'])); ?></td>
                                    <td><strong><?php echo $row['category']; ?></strong></td>
                                    <td><span class="badge badge-light border"><?php echo $row['account_name']; ?></span></td>
                                    <td class="small text-muted"><?php echo $row['description']; ?></td>
                                    <td>
                                        <?php 
                                            $type = $row['type'];
                                            $class = ($type == 'Income') ? 'text-income' : (($type == 'Expense') ? 'text-expense' : 'text-due');
                                            echo "<span class='$class font-weight-bold'>$type</span>";
                                        ?>
                                    </td>
                                    <td class="font-weight-bold <?php echo $class; ?>">
                                        <?php echo ($type == 'Income' || $type == 'To Receive') ? '+' : '-'; ?> 
                                        ৳<?php echo number_format($row['amount'], 2); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No transactions found. Start adding your daily entries!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>