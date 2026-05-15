<nav id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0">Hisab Kitab</h4>
        <small class="text-white-50">Vision Coders Edition</small>
    </div>

    <ul class="list-unstyled components">
        <li class="active">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        
        <li>
            <a href="#financeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-wallet"></i> Finance
            </a>
            <ul class="collapse list-unstyled" id="financeSubmenu">
                <li><a href="accounts.php">Manage Accounts</a></li>
                <li><a href="actions/add_transaction.php">New Transaction</a></li>
                <li><a href="transactions_history.php">All History</a></li>
            </ul>
        </li>

        <li>
            <a href="#dueSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="fas fa-hand-holding-usd"></i> Due History
            </a>
            <ul class="collapse list-unstyled" id="dueSubmenu">
                <li><a href="dues.php?type=to_pay">To Pay (Baki)</a></li>
                <li><a href="dues.php?type=to_receive">To Receive (Paona)</a></li>
            </ul>
        </li>

        <li>
            <a href="actions/add_goal.php"><i class="fas fa-bullseye"></i> Goals & To-Do</a>
        </li>

        <li>
            <a href="notes.php"><i class="fas fa-sticky-note"></i> Personal Notes</a>
        </li>

        <li>
            <a href="reports.php"><i class="fas fa-chart-pie"></i> Financial Reports</a>
        </li>

        <hr class="bg-light mx-3 opacity-25">

        <li>
            <a href="settings.php"><i class="fas fa-user-cog"></i> Profile Settings</a>
        </li>
        
        <li>
            <a href="auth/logout.php" class="text-warning"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
    </ul>
</nav>