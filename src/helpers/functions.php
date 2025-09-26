<?php
// This file contains helper functions used throughout the application.

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function formatCurrency($amount) {
    return number_format($amount, 2, '.', ',');
}
?>