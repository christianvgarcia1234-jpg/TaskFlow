<?php
session_start();
require __DIR__ . "/../../includes/auth.php";
require_login();
require __DIR__ . "/../../config/db.php";

$user_id = $_SESSION["user_id"];
$success = "";
$error = "";

/* -----------------------------
   ADD TASK
------------------------------ */
if (isset($_POST["add_task"])) {
    $title     = trim($_POST["task_title"]);
    $location  = trim($_POST["task_location"]);
    $due_time  = $_POST["task_due_time"];

    if ($title && $due_time) {
        $stmt = $pdo->prepare("
            INSERT INTO tasks (user_id, title, location, due_date, completed)
            VALUES (?, ?, ?, ?, 0)
        ");
        $stmt->execute([$user_id, $title, $location, $due_time]);
        $success = "Task added successfully.";
    } else {
        $error = "Task title and date/time are required.";
    }
}

/* -----------------------------
   COMPLETE TASK
------------------------------ */
if (isset($_POST["complete_task"])) {
    $task_id = (int)$_POST["task_id"];
    $stmt = $pdo->prepare("UPDATE tasks SET completed = 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$task_id, $user_id]);
    $success = "Task marked as complete.";
}

/* -----------------------------
   DELETE TASK
------------------------------ */
if (isset($_POST["delete_task"])) {
    $task_id = (int)$_POST["task_id"];
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$task_id, $user_id]);
    $success = "Task deleted.";
}

/* -----------------------------
   ADD APPOINTMENT
------------------------------ */
if (isset($_POST["add_appointment"])) {
    $title    = trim($_POST["appt_title"]);
    $location = trim($_POST["appt_location"]);
    $time     = $_POST["appt_time"];

    if ($title && $time) {
        $stmt = $pdo->prepare("
            INSERT INTO appointments (user_id, title, location, appointment_time)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $title, $location, $time]);
        $success = "Appointment added successfully.";
    } else {
        $error = "Appointment title and date/time are required.";
    }
}

/* -----------------------------
   DELETE APPOINTMENT
------------------------------ */
if (isset($_POST["delete_appointment"])) {
    $appt_id = (int)$_POST["appt_id"];
    $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ? AND user_id = ?");
    $stmt->execute([$appt_id, $user_id]);
    $success = "Appointment deleted.";
}

/* -----------------------------
   FETCH DATA
------------------------------ */
$tasks = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY due_date ASC");
$tasks->execute([$user_id]);

$appointments = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_time ASC");
$appointments->execute([$user_id]);

include __DIR__ . "/../../includes/header.php";
?>

<style>
/* Floating banner */
.banner {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    padding: 14px 22px;
    border-radius: 8px;
    font-weight: 600;
    z-index: 9999;
    opacity: 0;
    animation: fadeSlide 4s ease forwards;
}
.success-banner { background: #16a34a; color: white; }
.error-banner { background: #dc2626; color: white; }

@keyframes fadeSlide {
    0% { opacity: 0; transform: translate(-50%, -20px); }
    10% { opacity: 1; transform: translate(-50%, 0); }
    80% { opacity: 1; transform: translate(-50%, 0); }
    100% { opacity: 0; transform: translate(-50%, -20px); }
}

/* Layout */
.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    width: 100%;
    margin-top: 2rem;
}
.card { width: 100%; }
.scroll-area {
    max-height: 420px;
    overflow-y: auto;
    padding-right: 6px;
}
</style>

<div class="page" style="max-width: 1400px; margin: auto;">

    <h2>Your Dashboard</h2>

    <!-- Floating banners -->
    <?php if ($success): ?>
        <div class="banner success-banner"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="banner error-banner"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="dashboard-grid">

        <!-- LEFT COLUMN: TASKS -->
        <div>
            <div class="card">
                <h3>Add Task</h3>
                <form method="POST" class="auth-form">
                    <input name="task_title" placeholder="Task Title" required>
                    <input name="task_location" placeholder="Location (optional)">
                    <input type="datetime-local" name="task_due_time" required>
                    <button class="btn primary" name="add_task">Add Task</button>
                </form>
            </div>

            <div class="card">
                <h3>Your Tasks</h3>
                <div class="scroll-area">

                    <?php if ($tasks->rowCount() === 0): ?>
                        <p class="muted">You have no tasks yet.</p>
                    <?php endif; ?>

                    <?php foreach ($tasks as $t): ?>
                        <div class="card" style="margin-top:1rem;">
                            <strong><?= htmlspecialchars($t["title"]) ?></strong>

                            <?php if (!empty($t["location"])): ?>
                                <p><strong>Location:</strong> <?= htmlspecialchars($t["location"]) ?></p>
                            <?php endif; ?>

                            <small>
                                Due: <?= date("F j, Y g:i A", strtotime($t["due_date"])) ?>
                            </small>

                            <?php if ((int)$t["completed"] === 0): ?>
                                <form method="POST" style="margin-top:0.5rem;">
                                    <input type="hidden" name="task_id" value="<?= (int)$t["id"] ?>">
                                    <button class="btn" name="complete_task">Mark Complete</button>
                                </form>
                            <?php else: ?>
                                <p class="success" style="margin-top:0.5rem;">Completed</p>
                            <?php endif; ?>

                            <form method="POST" style="margin-top:0.5rem;">
                                <input type="hidden" name="task_id" value="<?= (int)$t["id"] ?>">
                                <button class="btn danger" name="delete_task">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: APPOINTMENTS -->
        <div>
            <div class="card">
                <h3>Add Appointment</h3>
                <form method="POST" class="auth-form">
                    <input name="appt_title" placeholder="Appointment Title" required>
                    <input name="appt_location" placeholder="Location (optional)">
                    <input type="datetime-local" name="appt_time" required>
                    <button class="btn primary" name="add_appointment">Add Appointment</button>
                </form>
            </div>

            <div class="card">
                <h3>Your Appointments</h3>
                <div class="scroll-area">

                    <?php if ($appointments->rowCount() === 0): ?>
                        <p class="muted">You have no appointments scheduled.</p>
                    <?php endif; ?>

                    <?php foreach ($appointments as $a): ?>
                        <div class="card" style="margin-top:1rem;">
                            <strong><?= htmlspecialchars($a["title"]) ?></strong>

                            <?php if (!empty($a["location"])): ?>
                                <p><strong>Location:</strong> <?= htmlspecialchars($a["location"]) ?></p>
                            <?php endif; ?>

                            <small>
                                At: <?= date("F j, Y g:i A", strtotime($a["appointment_time"])) ?>
                            </small>

                            <form method="POST" style="margin-top:0.5rem;">
                                <input type="hidden" name="appt_id" value="<?= (int)$a["id"] ?>">
                                <button class="btn danger" name="delete_appointment">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>