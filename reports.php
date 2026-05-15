<?php 
// ১. আউটপুট বাফারিং এবং সেশন শুরু (এটি এরর প্রতিরোধ করবে)
ob_start();
session_start();
include 'config/db.php'; 

// ২. সেশন চেক (এটি অবশ্যই কোনো HTML ইনক্লুড করার আগে হতে হবে)
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// ৩. ডাটা ফিল্টারিং লজিক (মাসিক বা বার্ষিক রিপোর্ট)
$month = isset($_GET['month']) ? $_GET['month'] : date('m');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// রিপোর্ট ডাটা কুয়েরি
$report_query = "SELECT * FROM transactions WHERE user_id = $uid 
                 AND MONTH(date) = '$month' AND YEAR(date) = '$year' 
                 ORDER BY date DESC";
$report_result = $conn->query($report_query);

// সামারি ক্যালকুলেশন
$total_inc = $conn->query("SELECT SUM(amount) FROM transactions WHERE user_id=$uid AND type='Income' AND MONTH(date)='$month' AND YEAR(date)='$year'")->fetch_row()[0] ?? 0;
$total_exp = $conn->query("SELECT SUM(amount) FROM transactions WHERE user_id=$uid AND type='Expense' AND MONTH(date)='$month' AND YEAR(date)='$year'")->fetch_row()[0] ?? 0;

// ৪. এখন হেডার ইনক্লুড করুন (সব লজিক শেষ হওয়ার পর)
include 'includes/header.php'; 
?>

<div class="d-flex" id="wrapper">
    <?php include 'includes/sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4">
            <h4 class="m-0 font-weight-bold text-primary">Financial Reports</h4>
        </nav>

        <div class="container-fluid p-4">
            <!-- ফিল্টার সেকশন -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" class="form-inline">
                        <label class="mr-2">Select Month: </label>
                        <select name="month" class="form-control form-control-sm mr-3">
                            <?php for($m=1; $m<=12; $m++): ?>
                                <option value="<?php echo sprintf("%02d", $m); ?>" <?php if($month == $m) echo 'selected'; ?>>
                                    <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                                </option>
                            <?php endfor; ?>
                        </select>

                        <label class="mr-2">Year: </label>
                        <select name="year" class="form-control form-control-sm mr-3">
                            <option value="2025" <?php if($year == '2025') echo 'selected'; ?>>2025</option>
                            <option value="2026" <?php if($year == '2026') echo 'selected'; ?>>2026</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm px-4">Generate Report</button>
                    </form>
                </div>
            </div>

            <!-- স্ট্যাটাস কার্ডস -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card bg-success text-white shadow border-0">
                        <div class="card-body py-3">
                            <small>Total Income</small>
                            <h3 class="mb-0">৳<?php echo number_format($total_inc, 2); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-danger text-white shadow border-0">
                        <div class="card-body py-3">
                            <small>Total Expense</small>
                            <h3 class="mb-0">৳<?php echo number_format($total_exp, 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ট্রানজেকশন লিস্ট টেবিল -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="m-0 font-weight-bold">Transactions Breakdown</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Category/Source</th>
                                    <th>Type</th>
                                    <th class="text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($report_result->num_rows > 0): ?>
                                    <?php while($row = $report_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><small><?php echo date('d M, Y', strtotime($row['date'])); ?></small></td>
                                            <td><?php echo $row['category'] ?? 'General'; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo ($row['type'] == 'Income') ? 'success' : 'danger'; ?>">
                                                    <?php echo $row['type']; ?>
                                                </span>
                                            </td>
                                            <td class="text-right font-weight-bold">
                                                ৳<?php echo number_format($row['amount'], 2); ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No transactions found for this period.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- প্রিন্ট বাটন -->
            <div class="mt-3">
                <button onclick="window.print()" class="btn btn-dark btn-sm shadow-sm px-4">
                    <i class="fas fa-print mr-1"></i> Print Report
                </button>
            </div>
        </div>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
ob_end_flush(); // বাফার ক্লিন করা
?>