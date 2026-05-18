<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('/admin/login.php');
    }
}

function loginUser($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['parola'])) {
        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['user_name']= $user['nume'];
        $_SESSION['user_email']=$user['email'];
        $_SESSION['rol']      = $user['rol'];
        logAction($user['user_id'], 'Autentificare');
        return true;
    }
    return false;
}

function loginAdmin($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['parola'])) {
        $_SESSION['admin_id']   = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['nume'];
        $_SESSION['admin_rol']  = $admin['rol'];
        return true;
    }
    return false;
}

function logoutUser() {
    if (isLoggedIn()) {
        logAction($_SESSION['user_id'], 'Deconectare');
    }
    session_destroy();
}