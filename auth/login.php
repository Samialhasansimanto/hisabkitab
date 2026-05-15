<?php
session_start(); // সেশন শুরু করা নিশ্চিত করুন
include '../config/db.php'; // ডাটাবেস কানেকশন ইনক্লুড

// যদি ইউজার আগে থেকে লগইন থাকে, তবে ড্যাশবোর্ডে পাঠিয়ে দিবে
if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']); // SQL Injection সুরক্ষা
    $password = $_POST['password'];

    // ইউজার খোঁজার কুয়েরি
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // পাসওয়ার্ড ভেরিফাই করা
        if (password_verify($password, $user['password'])) {
            // সেশন ডাটা সেট করা
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['full_name'];
            
            if(isset($user['profession'])){
                $_SESSION['profession'] = $user['profession'];
            }

            header("Location: ../dashboard.php");
            exit();
        } else {
            $error = "ভুল পাসওয়ার্ড! আবার চেষ্টা করুন।";
        }
    } else {
        $error = "এই ইমেইল দিয়ে কোনো অ্যাকাউন্ট খুঁজে পাওয়া যায়নি!";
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
    <title>Login - Hisab Kitab</title>
    <style>
        body { 
            margin: 0; padding: 0; min-height: 100vh;
            display: flex; align-items: center; position: relative;
            font-family: 'Poppins', sans-serif; overflow-x: hidden;
        }

        /* ব্যাকগ্রাউন্ড ব্লার ইমেজ লেয়ার */
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('../assets/images/bglog.png'); 
            background-size: cover; background-position: center;
            filter: blur(8px); -webkit-filter: blur(8px);
            transform: scale(1.1); z-index: -1;
        }

        body::after {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4); z-index: -1;
        }

        .card { 
            border: none; border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.4); 
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .btn-primary { 
            background-color: #4e73df; border: none; 
            border-radius: 50px; font-weight: 600; transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #224abe; transform: translateY(-2px);
        }

        .btn-social {
            border-radius: 50px; font-weight: 500; font-size: 13px;
            margin-bottom: 10px; transition: 0.3s;
        }

        .btn-social:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }

        .divider {
            display: flex; align-items: center; text-align: center; margin: 20px 0;
            color: #858796; font-size: 12px; text-transform: uppercase;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; border-bottom: 1px solid #e3e6f0;
        }
        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }

        .brand-logo { font-size: 28px; font-weight: 700; color: #4e73df; }
        .form-control { border-radius: 10px; background: #f8f9fc; border: 1px solid #e3e6f0; }
        .form-control:focus { background: #fff; box-shadow: none; border-color: #4e73df; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4 my-5">
                <div class="text-center mb-4">
                    <div class="brand-logo mb-1"><i class="fas fa-wallet mr-2"></i>Hisab Kitab</div>
                    <p class="text-muted small">Vision Coders Finance Management</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 text-center small">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-primary btn-block py-2 mt-3 shadow-sm">
                        Login Now <i class="fas fa-sign-in-alt ml-2"></i>
                    </button>
                </form>

                <div class="divider">Or Login With</div>

                <div class="row no-gutters">
                    <div class="col-6 pr-1">
                        <a href="#" class="btn btn-outline-danger btn-block btn-social">
                            <i class="fab fa-google mr-1"></i> Google
                        </a>
                    </div>
                    <div class="col-6 pl-1">
                        <a href="#" class="btn btn-outline-primary btn-block btn-social">
                            <i class="fab fa-facebook-f mr-1"></i> Facebook
                        </a>
                    </div>
                </div>
                <div class="row no-gutters">
                    <div class="col-6 pr-1">
                        <a href="#" class="btn btn-outline-info btn-block btn-social">
                            <i class="fab fa-yahoo mr-1"></i> Yahoo
                        </a>
                    </div>
                    <div class="col-6 pl-1">
                        <a href="#" class="btn btn-outline-dark btn-block btn-social">
                            <i class="fab fa-github mr-1"></i> GitHub
                        </a>
                    </div>
                </div>

                <div class="text-center mt-3 border-top pt-3">
                    <a href="../index.php" class="text-muted small text-decoration-none">
                        <i class="fas fa-home mr-1"></i> Back to Welcome Page
                    </a>
                    <p class="text-muted small mt-2 mb-0">Don't have an account? <a href="register.php" class="font-weight-bold text-primary">Sign Up</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>