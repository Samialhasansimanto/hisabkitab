<?php 
session_start();
include 'config/db.php'; 

// সেশন ভেরিফিকেশন
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// ইউজারের বর্তমান তথ্য আনা
$user_query = $conn->query("SELECT * FROM users WHERE id = $uid");
$user_data = $user_query->fetch_assoc();

include 'includes/header.php'; 
?>

<div class="d-flex" id="wrapper">
    <!-- সাইডবার ইনক্লুড -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- মেইন কন্টেন্ট -->
    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4">
            <button class="btn btn-primary btn-sm" id="menu-toggle"><i class="fas fa-bars"></i></button>
            <div class="ml-auto font-weight-bold text-dark">
                <i class="fas fa-cog mr-2"></i> Account Settings
            </div>
        </nav>

        <div class="container-fluid p-4">
            <!-- সাকসেস বা এরর মেসেজ দেখানোর জন্য -->
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo htmlspecialchars($_GET['msg']); ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- প্রোফাইল ইনফো আপডেট -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Profile Information</h6>
                        </div>
                        <div class="card-body">
                            <form action="actions/update_profile.php" method="POST">
                        <div class="form-group">
    <label class="small font-weight-bold">Username</label>
    <!-- value এর ভেতর PHP echo করার সময় htmlspecialchars ব্যবহার করা নিরাপদ -->
    <input type="text" name="username" class="form-control" value="<?php echo isset($user_data['username']) ? htmlspecialchars($user_data['username']) : ''; ?>" required>
</div>

<div class="form-group">
    <label class="small font-weight-bold">Email Address</label>
    <input type="email" name="email" class="form-control" value="<?php echo isset($user_data['email']) ? htmlspecialchars($user_data['email']) : ''; ?>" required>
</div>
                                <div class="form-group">
                                    <label class="small font-weight-bold">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo $user_data['email']; ?>" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">Update Profile</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- পাসওয়ার্ড পরিবর্তন -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-info">Change Password</h6>
                        </div>
                        <div class="card-body">
                            <form action="actions/change_password.php" method="POST">
                                <div class="form-group">
                                    <label class="small font-weight-bold">Current Password</label>
                                    <input type="password" name="current_pass" class="form-control" placeholder="••••••••" required>
                                </div>
                                <div class="form-group">
                                    <label class="small font-weight-bold">New Password</label>
                                    <input type="password" name="new_pass" class="form-control" placeholder="••••••••" required>
                                </div>
                                <button type="submit" class="btn btn-info text-white btn-sm px-4 shadow-sm">Change Password</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- বিপদজনক জোন (Delete Account) -->
                <div class="col-lg-12">
                    <div class="card shadow border-0 border-left-danger">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold text-danger mb-1">Delete Account</h6>
                                <p class="text-muted small mb-0">একবার অ্যাকাউন্ট ডিলিট করলে আপনার সব ডাটা চিরতরে মুছে যাবে।</p>
                            </div>
                            <button class="btn btn-danger btn-sm" onclick="confirmDelete()">Delete Permanently</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Sidebar toggle logic
    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });

    // Account Delete Confirmation
    function confirmDelete() {
        if (confirm("Are you absolutely sure? This action cannot be undone.")) {
            window.location.href = "actions/delete_account.php";
        }
    }
</script>

<?php include 'includes/footer.php'; ?>