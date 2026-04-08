<?php
session_start();
require "../config/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
        $error = "Email already exists.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role, status) VALUES (?, ?, ?, 'user', 'active')");
        $stmt->execute([$name, $email, $password]);

        $success = "Account created successfully.";
    }
}

include "../includes/header.php";
?>
<section class="hero">
    <div class="hero-card">
        <h1>Create User</h1>
        <p>Register a new TaskFlow account.</p>

        <div class="auth-card">
            <form method="POST" class="auth-form">
                <input name="name" placeholder="Full Name" required>
                <input name="email" type="email" placeholder="Email" required>
                <input name="password" type="password" placeholder="Password" required>
                <button class="btn primary">Register</button>
            </form>

            <?php if ($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

            <?php if ($success): ?>
                <p class="success"><?php echo $success; ?></p>
            <?php endif; ?>

            <p class="muted" style="margin-top:1rem;">
                <a href="/TaskFlow/public/index.php">Back to Login</a>
            </p>
        </div>
    </div>
</section>
<?php include "../includes/footer.php"; ?>