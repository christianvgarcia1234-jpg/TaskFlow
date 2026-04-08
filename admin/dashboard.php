<?php
require "../../includes/auth.php";
require_admin();
require "../../config/db.php";
include "../../includes/header.php";

// Fetch quick stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// If you don't have a tasks table yet, set this to 0
try {
    $totalTasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
} catch (Exception $e) {
    $totalTasks = 0;
}
?>
<div class="page">
    <h2>Admin Dashboard</h2>

    <div class="grid-2">
        <div class="card stat-card">
            <h3>Total Users</h3>
            <p class="stat-number"><?php echo $totalUsers; ?></p>
        </div>

        <div class="card stat-card">
            <h3>Total Tasks</h3>
            <p class="stat-number"><?php echo $totalTasks; ?></p>
        </div>
    </div>

    <div class="card">
        <h3>Welcome, Admin</h3>
        <p style="margin-top: .5rem; color: #9ca3af;">
            Use the navigation bar above to manage users, view tasks, or handle appointments.
        </p>
    </div>
</div>
<?php include "../../includes/footer.php"; ?>