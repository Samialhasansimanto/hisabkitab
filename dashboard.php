<?php 
session_start();
include 'config/db.php'; 

// ১. সেশন ভেরিফিকেশন
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$uname = $_SESSION['username'];

// ২. ডাটা ক্যালকুলেশন (Database Summaries)
$cash = $conn->query("SELECT SUM(balance) FROM accounts WHERE user_id=$uid AND type='Cash'")->fetch_row()[0] ?? 0;
$bank = $conn->query("SELECT SUM(balance) FROM accounts WHERE user_id=$uid AND type='Bank'")->fetch_row()[0] ?? 0;
$wallet = $conn->query("SELECT SUM(balance) FROM accounts WHERE user_id=$uid AND type='Mobile Wallet'")->fetch_row()[0] ?? 0;

$monthly_income = $conn->query("SELECT SUM(amount) FROM transactions WHERE user_id=$uid AND type='Income' AND MONTH(date) = MONTH(CURRENT_DATE) AND YEAR(date) = YEAR(CURRENT_DATE)")->fetch_row()[0] ?? 0;
$monthly_expense = $conn->query("SELECT SUM(amount) FROM transactions WHERE user_id=$uid AND type='Expense' AND MONTH(date) = MONTH(CURRENT_DATE) AND YEAR(date) = YEAR(CURRENT_DATE)")->fetch_row()[0] ?? 0;

$paona = $conn->query("SELECT SUM(amount) FROM transactions WHERE user_id=$uid AND type='To Receive' AND status='Pending'")->fetch_row()[0] ?? 0;
$baki = $conn->query("SELECT SUM(amount) FROM transactions WHERE user_id=$uid AND type='To Pay' AND status='Pending'")->fetch_row()[0] ?? 0;

include 'includes/header.php'; 
?>

<div class="d-flex" id="wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 shadow-sm">
            <button class="btn btn-primary btn-sm" id="menu-toggle"><i class="fas fa-bars"></i></button>
            
            <div class="ml-auto d-flex align-items-center">
                <a href="index.php" class="btn btn-outline-primary btn-sm mr-2 shadow-sm">
                    <i class="fas fa-home mr-1"></i> Home
                </a>

                <button class="btn btn-info btn-sm mr-3 shadow-sm" data-toggle="modal" data-target="#reportModal">
                    <i class="fas fa-file-alt mr-1"></i> Reports
                </button>

                <a href="index.php" class="btn btn-outline-primary btn-sm mr-2 shadow-sm" style="border-radius: 20px;">
    <i class="fas fa-home mr-1"></i> Welcome Page
</a>

                <span class="text-muted mr-3 small d-none d-md-inline">Welcome, <strong><?php echo $uname; ?></strong></span>
                
                <a href="auth/logout.php" class="btn btn-outline-danger btn-sm" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Main Cash</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">৳<?php echo number_format($cash, 2); ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Bank Account</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">৳<?php echo number_format($bank, 2); ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="dues.php?type=to_receive" class="text-decoration-none">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Paona (Assets)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">৳<?php echo number_format($paona, 2); ?></div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="dues.php?type=to_pay" class="text-decoration-none">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Baki (Liabilities)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">৳<?php echo number_format($baki, 2); ?></div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3 bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">Monthly Expense vs Income</h6>
                        </div>
                        <div class="card-body" style="height: 350px;">
                            <canvas id="financeChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3 small"><i class="fas fa-sticky-note text-warning"></i> Quick Note</h6>
                            <form action="actions/save_note.php" method="POST">
                                <textarea name="note_content" class="form-control form-control-sm mb-2" rows="3" placeholder="Save a reminder..."></textarea>
                                <button type="submit" class="btn btn-dark btn-sm btn-block shadow-sm">Save Note</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('financeChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Income (৳)', 'Expense (৳)'],
            datasets: [{
                label: 'This Month',
                data: [<?php echo $monthly_income; ?>, <?php echo $monthly_expense; ?>],
                backgroundColor: ['#4e73df', '#e74a3b'],
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });

    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });
</script>

<?php include 'includes/footer.php'; ?>