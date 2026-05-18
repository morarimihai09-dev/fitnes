<?php
require_once __DIR__ . '/../config/database.php';

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function isMember() {
    return isset($_SESSION['user_id']) && $_SESSION['rol'] === 'membru';
}

function logAction($user_id, $actiune, $ip = null) {
    $db = getDB();
    $ip = $ip ?? ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    $stmt = $db->prepare("INSERT INTO authentication_logs (user_id, actiune, ip_address) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $actiune, $ip]);
}

function generateStars($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= $i <= $rating ? '★' : '☆';
    }
    return $stars;
}

function getActiveSubscription($user_id) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM subscriptions WHERE user_id = ? AND status = 'Activ' AND data_expirare >= CURDATE() ORDER BY data_expirare DESC LIMIT 1");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function formatDate($date) {
    return date('d.m.Y', strtotime($date));
}

function formatDateTime($datetime) {
    return date('d.m.Y H:i', strtotime($datetime));
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function alertMessage($type, $message) {
    return "<div class='alert alert-{$type}'>{$message}</div>";
}