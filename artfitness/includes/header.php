<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/../includes/auth.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Art Fitness Club - Cel mai bun club de fitness din Republica Moldova. Antrenamente, programe fitness, yoga, pilates.">
    <meta name="keywords" content="fitness, club, Moldova, antrenamente, yoga, pilates, HIIT, abonament">
    <meta name="robots" content="index, follow">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?>Art Fitness Club</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💪</text></svg>">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <a href="<?= SITE_URL ?>/index.php" class="logo">
                <span class="logo-icon">💪</span>
                <div class="logo-text">
                    <span class="logo-main">ART FITNESS</span>
                    <span class="logo-sub">CLUB · MOLDOVA</span>
                </div>
            </a>
            <button class="burger" id="burgerBtn" aria-label="Meniu">
                <span></span><span></span><span></span>
            </button>
            <nav class="main-nav" id="mainNav">
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage==='index.php'?'active':'' ?>">Acasă</a></li>
                    <li><a href="<?= SITE_URL ?>/despre.php" class="<?= $currentPage==='despre.php'?'active':'' ?>">Despre noi</a></li>
                    <li><a href="<?= SITE_URL ?>/servicii.php" class="<?= $currentPage==='servicii.php'?'active':'' ?>">Servicii</a></li>
                    <li><a href="<?= SITE_URL ?>/programe.php" class="<?= $currentPage==='programe.php'?'active':'' ?>">Programe</a></li>
                    <li><a href="<?= SITE_URL ?>/membre.php" class="<?= $currentPage==='membre.php'?'active':'' ?>">Membre</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage==='contact.php'?'active':'' ?>">Contact</a></li>
                </ul>
                <div class="nav-auth">
                    <?php if (isLoggedIn()): ?>
                        <a href="<?= SITE_URL ?>/member/dashboard.php" class="btn btn-outline">Cont meu</a>
                        <a href="<?= SITE_URL ?>/logout.php" class="btn btn-primary">Ieșire</a>
                    <?php else: ?>
                        <a href="<?= SITE_URL ?>/login.php" class="btn btn-outline">Autentificare</a>
                        <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary">Înregistrare</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </div>
</header>