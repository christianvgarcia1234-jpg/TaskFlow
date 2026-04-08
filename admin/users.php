<?php
require __DIR__ . "/../../includes/auth.php";
require_admin();
require __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../includes/header.php";

// Handle role update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"], $_POST["role"])) {
    $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$_POST["role"], $_POST["user_id"]]);
}

// Fetch all users
$users = $pdo->query("SELECT id, name, email, role, status, created_at FROM users ORDER BY created_at DESC")->fetchAll();
?>
<div class="page">
    <h2>Manage Users</h2>

    <div class="page-actions">
        <a href="/TaskFlow/public/admin/register.php" class="btn primary">+ Create User</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo $u["id"]; ?></td>
                    <td><?php echo htmlspecialchars($u["name"]); ?></td>
                    <td><?php echo htmlspecialchars($u["email"]); ?></td>
                    <td>
                        <span class="badge <?php echo $u["role"]; ?>">
                            <?php echo ucfirst($u["role"]); ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge status-<?php echo strtolower($u["status"]); ?>">
                            <?php echo ucfirst($u["status"]); ?>
                        </span>
                    </td>
                    <td><?php echo $u["created_at"]; ?></td>
                    <td>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="user_id" value="<?php echo $u["id"]; ?>">
                            <select name="role" class="role-select">
                                <option value="user"  <?php if ($u["role"] === "user")  echo "selected"; ?>>User</option>
                                <option value="admin" <?php if ($u["role"] === "admin") echo "selected"; ?>>Admin</option>
                            </select>
                            <button class="btn small">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . "/../../includes/footer.php"; ?>