<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <style>

    /* সাইডবার ডিফল্ট হাইড এবং অ্যানিমেশন */
    #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
    #sidebar-wrapper {
        margin-left: -15rem;
        transition: margin 0.3s ease-in-out;
    }
    @media (min-width: 768px) {
        #sidebar-wrapper { margin-left: -15rem; }
        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
    }

    /* পপআপ মোশন ইফেক্ট */
    .modal.fade .modal-dialog {
        transform: scale(0.8);
        transition: transform 0.3s ease-out;
    }
    .modal.show .modal-dialog { transform: scale(1); }

        
#wrapper {
    display: flex;
    width: 100%;
    align-items: stretch;
}

#sidebar {
    min-width: 250px;
    max-width: 250px;
    background: #4e73df;
    color: #fff;
    transition: all 0.3s;
    min-height: 100vh;
}

#sidebar .sidebar-header {
    padding: 20px;
    background: #375dd0;
    text-align: center;
}

#sidebar ul.components {
    padding: 20px 0;
}

#sidebar ul li a {
    padding: 15px 25px;
    font-size: 1.1em;
    display: block;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: 0.3s;
}

#sidebar ul li a:hover {
    color: #fff;
    background: rgba(255, 255, 255, 0.1);
}

#sidebar ul li.active > a {
    color: #fff;
    background: rgba(0, 0, 0, 0.1);
    border-left: 5px solid #fff;
}

#sidebar ul li a i {
    margin-right: 10px;
    width: 20px;
}

@media (max-width: 768px) {
    #sidebar {
        margin-left: -250px;
    }
    #sidebar.active {
        margin-left: 0;
    }
}
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc;
        }

        /* Animated Title Styling */
        .scrolling-text-container {
            overflow: hidden;
            white-space: nowrap;
            width: 200px; /* Adjust based on your layout */
        }

        .scrolling-text {
            display: inline-block;
            font-weight: 600;
            color: #4e73df;
            animation: moveText 10s linear infinite;
        }

        @keyframes moveText {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        /* Navbar Customization */
        .navbar {
            background: #ffffff !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand img {
            max-height: 45px;
            width: auto;
        }

        .nav-link {
            color: #5a5c69 !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #4e73df !important;
        }

        .user-profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #4e73df;
        }
    </style>
</head>

<!-- Scripts: jQuery and Bootstrap Bundle (includes Popper) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        // মেনু টগল বাটন ক্লিক করলে কাজ করবে
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });
    });
</script>
</body>

<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <!-- Logo Area (Transparent PNG) -->
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <div class="scrolling-text-container">
                <span class="scrolling-text">Hisab Kitab</span>
            </div>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="actions/add_transaction.php"><i class="fas fa-plus-circle"></i> Add Entry</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="reports.php"><i class="fas fa-file-invoice-dollar"></i> Reports</a>
                </li>
                
                <!-- User Session Profile -->
                <!-- <?php if(isset($_SESSION['username'])): ?>
                <li class="nav-item dropdown ml-lg-3">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" data-toggle="dropdown">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                            <?php echo $_SESSION['username']; ?>
                        </span>
                        <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=4e73df&color=fff" class="user-profile-img">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                        <a class="dropdown-item" href="#"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile</a>
                        <a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i> Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php" data-toggle="modal" data-target="#logoutModal">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                        </a>
                    </div>
                </li> -->
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>