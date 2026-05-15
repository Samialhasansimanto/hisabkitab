<?php
include '../config/db.php';
session_start();

// ইউজার লগইন থাকলে ড্যাশবোর্ডে পাঠিয়ে দিবে
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['signup'])) {
    // ডাটা স্যানিটাইজ করা
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $profession = mysqli_real_escape_string($conn, $_POST['profession']);
    $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    // ইমেইল আগে থেকেই আছে কি না চেক করা
    $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check_email->num_rows > 0) {
        $error = "এই ইমেইলটি অলরেডি ব্যবহার করা হয়েছে!";
    } else {
        // ১. ইউজার ইনসার্ট করা
        $sql = "INSERT INTO users (full_name, email, password, profession) VALUES ('$name', '$email', '$password', '$profession')";
        
        if ($conn->query($sql)) {
            $uid = $conn->insert_id;

            // ২. অটোমেটিক কিছু একাউন্ট তৈরি করে দেওয়া
            $conn->query("INSERT INTO accounts (user_id, account_name, type, balance) VALUES ($uid, 'Main Cash', 'Cash', 0.00)");
            $conn->query("INSERT INTO accounts (user_id, account_name, type, balance) VALUES ($uid, 'bKash Wallet', 'Mobile Wallet', 0.00)");

            echo "<script>alert('Account Created Successfully!'); window.location='login.php';</script>";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Signup - Hisab Kitab</title>
    <style>
        body { 
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            font-family: 'Poppins', sans-serif;
        }

        /* ব্যাকগ্রাউন্ড ব্লার ইমেজ লেয়ার */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('../assets/images/bglog.png'); 
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            -webkit-filter: blur(8px);
            transform: scale(1.1);
            z-index: -1;
        }

        /* ডার্ক ওভারলে লেয়ার */
        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4); 
            z-index: -1;
        }

        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(5px);
        }

        .btn-primary { 
            background-color: #4e73df; 
            border: none; 
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #224abe;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(34, 74, 190, 0.3);
        }

        .btn-outline-secondary {
            border-radius: 50px;
            font-weight: 500;
            border: 2px solid #eaecf4;
            color: #858796;
            transition: 0.3s;
        }

        .btn-outline-secondary:hover {
            background-color: #eaecf4;
            color: #3a3b45;
            text-decoration: none;
        }

        .text-primary { color: #4e73df !important; }

        .form-control {
            border: none;
            background-color: #f8f9fc;
            border-radius: 10px;
        }

        .form-control:focus {
            background-color: #fff;
            box-shadow: none;
            border: 1px solid #4e73df;
        }

        .login-link-section {
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center py-5">
        <div class="col-md-6">
            <div class="card p-4 shadow-lg">
                <div class="text-center mb-4">
                    <h3 class="text-primary font-weight-bold"><i class="fas fa-user-circle mr-2"></i>Hisab Kitab</h3>
                    <p class="text-muted small">Create your account to start managing finances</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 text-center small">
                        <i class="fas fa-exclamation-triangle mr-1"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="small font-weight-bold text-dark">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Password</label>
                        <input type="password" name="pass" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Your Profession</label>
                        <select name="profession" class="form-control">
                            <option value="Student">Student</option>
                            <option value="Job Holder">Job Holder</option>
                            <option value="Business Man">Business Man</option>
                            <option value="Freelancer">Freelancer</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="signup" class="btn btn-primary btn-block py-2 mt-4 shadow-sm">
                        Create Account <i class="fas fa-user-plus ml-2"></i>
                    </button>

                    <a href="../index.php" class="btn btn-outline-secondary btn-block py-2 mt-2 shadow-sm">
                        <i class="fas fa-home mr-2"></i> Back to Welcome Page
                    </a>
                </form>

                <div class="text-center mt-4 pt-3 login-link-section">
                    <p class="mb-0 text-muted small">Already have an account?</p>
                    <a href="login.php" class="text-primary font-weight-bold">
                        <i class="fas fa-sign-in-alt mr-1"></i> Back to Login Page
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>