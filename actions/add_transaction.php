<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// একাউন্ট লিস্ট ফেচ করা
$accounts_res = $conn->query("SELECT * FROM accounts WHERE user_id = $uid");

if (isset($_POST['submit_transaction'])) {
    // ডাটা স্যানিটাইজ করা
    $acc_id   = intval($_POST['account_id']);
    $type     = mysqli_real_escape_string($conn, $_POST['type']);
    $amount   = floatval($_POST['amount']);
    $cat      = mysqli_real_escape_string($conn, $_POST['category']);
    $desc     = mysqli_real_escape_string($conn, $_POST['description']);
    $date     = $_POST['date'];

    // ১. ট্রানজ্যাকশন ইনসার্ট করা
    $sql = "INSERT INTO transactions (user_id, account_id, type, amount, category, description, date) 
            VALUES ('$uid', '$acc_id', '$type', '$amount', '$cat', '$desc', '$date')";

    if ($conn->query($sql)) {
        // ২. ব্যালেন্স আপডেট লজিক (Income/To Receive হলে যোগ, Expense/To Pay হলে বিয়োগ)
        if ($type == 'Income' || $type == 'To Receive') {
            $update_sql = "UPDATE accounts SET balance = balance + $amount WHERE id = $acc_id AND user_id = $uid";
        } else {
            $update_sql = "UPDATE accounts SET balance = balance - $amount WHERE id = $acc_id AND user_id = $uid";
        }
        
        $conn->query($update_sql);
        echo "<script>alert('Transaction Successful!'); window.location='../dashboard.php';</script>";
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
    <title>Add Transaction - Hisab Kitab</title>
    <style>
        body { background: #f4f7f6; }
        .card { border: none; border-radius: 12px; }
        .card-header { background: #4e73df; color: white; border-radius: 12px 12px 0 0 !important; }
        .btn-primary { background: #4e73df; border: none; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header p-3">
                    <h5 class="mb-0"><i class="fas fa-exchange-alt"></i> New Financial Entry</h5>
                </div>
                <div class="card-body p-4">
                    <form action="add_transaction.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Entry Type</label>
                                <select name="type" class="form-control" required>
                                    <option value="Income">Income (+)</option>
                                    <option value="Expense">Expense (-)</option>
                                    <option value="To Pay">Baki / Debt (Liability)</option>
                                    <option value="To Receive">Paona / Due (Asset)</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Select Account</label>
                                <select name="account_id" class="form-control" required>
                                    <?php while($acc = $accounts_res->fetch_assoc()): ?>
                                        <option value="<?php echo $acc['id']; ?>">
                                            <?php echo $acc['account_name']; ?> (৳<?php echo number_format($acc['balance'], 2); ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Amount (৳)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">৳</span></div>
                                    <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Category</label>
                                <input type="text" name="category" class="form-control" placeholder="Food, Rent, Salary..." required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Transaction Date</label>
                                <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold">Notes</label>
                                <input type="text" name="description" class="form-control" placeholder="Short description...">
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="../dashboard.php" class="text-muted small text-decoration-none">Cancel & Return</a>
                            <button type="submit" name="submit_transaction" class="btn btn-primary px-4 py-2 shadow-sm">
                                <i class="fas fa-check-circle"></i> Save Transaction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>