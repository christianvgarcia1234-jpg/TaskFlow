<?php
session_start();
require __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];

        // Correct redirect logic
        if ($user["role"] === "admin") {
            header("Location: /TaskFlow/public/admin/dashboard.php");
        } else {
            header("Location: /TaskFlow/public/user/dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid email or password";
    }
}

include __DIR__ . "/../includes/header.php";
?>
<section class="hero">
    <div class="hero-card">
        <h1>Welcome to TaskFlow</h1>
        <p>Simple task and student tracking for your campus workflow.</p>

        <div class="page-actions" style="text-align:center; margin-bottom:1rem;">
            <a href="/TaskFlow/public/register.php" class="btn primary">
                + Create User
            </a>
        </div>

        <div class="auth-card">
            <h2>Login</h2>
            <form method="POST" class="auth-form">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button class="btn primary">Login</button>
            </form>

            <?php if ($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . "/../includes/footer.php"; ?>