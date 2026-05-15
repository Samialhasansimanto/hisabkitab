<?php 
// ১. সেশন এবং আউটপুট বাফারিং শুরু (সবার আগে থাকতে হবে)
ob_start(); 
session_start();
include 'config/db.php'; 

// ২. ইউজার লগইন চেক (Header ইনক্লুড করার আগেই এটি করতে হবে)
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// ৩. নতুন একাউন্ট যোগ করার লজিক (যদি ফর্ম সাবমিট হয়)
if(isset($_POST['add_account'])){
    $acc_name = mysqli_real_escape_string($conn, $_POST['account_name']);
    $acc_type = mysqli_real_escape_string($conn, $_POST['account_type']);
    $balance = mysqli_real_escape_string($conn, $_POST['initial_balance']);

    $sql = "INSERT INTO accounts (user_id, account_name, type, balance) VALUES ($uid, '$acc_name', '$acc_type', '$balance')";
    
    if($conn->query($sql)){
        header("Location: accounts.php?success=1");
        exit();
    }
}

// ৪. এখন হেডার এবং সাইডবার ইনক্লুড করুন (লজিক শেষ হওয়ার পর)
include 'includes/header.php'; 
?>

<div class="d-flex" id="wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4">
            <h4 class="m-0 text-primary font-weight-bold">Manage Accounts</h4>
        </nav>

        <div class="container-fluid p-4">
            <div class="row">
                <!-- একাউন্ট লিস্ট টেবিল -->
                <div class="col-md-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-white">
                            <h6 class="m-0 font-weight-bold text-primary">Your Financial Accounts</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover border">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Account Name</th>
                                            <th>Type</th>
                                            <th>Balance</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $accounts = $conn->query("SELECT * FROM accounts WHERE user_id=$uid");
                                        if($accounts->num_rows > 0){
                                            while($row = $accounts->fetch_assoc()){
                                                echo "<tr>
                                                        <td><i class='fas fa-wallet mr-2 text-muted'></i> {$row['account_name']}</td>
                                                        <td><span class='badge badge-info'>{$row['type']}</span></td>
                                                        <td class='font-weight-bold'>৳" . number_format($row['balance'], 2) . "</td>
                                                        <td>
                                                            <a href='actions/delete_account.php?id={$row['id']}' class='text-danger' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i></a>
                                                        </td>
                                                      </tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='4' class='text-center'>No accounts found.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- নতুন একাউন্ট যোগ করার ফর্ম -->
                <div class="col-md-4">
                    <div class="card shadow border-left-primary">
                        <div class="card-body">
                            <h5 class="font-weight-bold text-dark mb-4">Add New Account</h5>
                            <form action="accounts.php" method="POST">
                                <div class="form-group small">
                                    <label>Account Name</label>
                                    <input type="text" name="account_name" class="form-control form-control-sm" placeholder="e.g. Dutch Bangla Bank" required>
                                </div>
                                <div class="form-group small">
                                    <label>Account Type</label>
                                    <select name="account_type" class="form-control form-control-sm" required>
                                        <option value="Cash">Cash</option>
                                        <option value="Bank">Bank</option>
                                        <option value="Mobile Wallet">Mobile Wallet</option>
                                    </select>
                                </div>
                                <div class="form-group small">
                                    <label>Initial Balance</label>
                                    <input type="number" step="0.01" name="initial_balance" class="form-control form-control-sm" placeholder="0.00" required>
                                </div>
                                <button type="submit" name="add_account" class="btn btn-primary btn-sm btn-block shadow-sm mt-4">
                                    <i class="fas fa-plus-circle mr-1"></i> Create Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
ob_end_flush(); // বাফার খালি করা
?>