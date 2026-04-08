<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: /TaskFlow/public/index.php");
        exit();
    }
}

function require_admin() {
    if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
        header("Location: /TaskFlow/public/index.php");
        exit();
    }
}