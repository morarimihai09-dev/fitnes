<?php
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Dashboard Membru';
$db = getDB();
$uid = $_SESSION['user_id'];

$user = $db->prepare("SELECT * FROM users WHERE user_id = ?");
$user->execute([$uid]); $user = $user->fetch();

$subscription = getActiveSubscription($uid);

$reservations_count = $db->prepare("SELECT COUNT(*) FROM reservations WHERE user_id = ?");
$reservations_count->execute([$uid]); $rc = $reservations_count->fetchColumn();

$reviews_count = $db->prepare("SELECT COUNT(*) FROM reviews WHERE user_id = ?");
$reviews_count->execute([$uid]); $rvc = $reviews_count->fetchColumn();

$upcoming = $db->prepare("
    SELECT r.*, s.data_sesiune, fp.nume_program
    FROM reservations r
    JOIN sessions s ON r.session_id = s.session_id
    JOIN fitness_programs fp ON s.program_id = fp.program_id
    WHERE r.user_id = ? AND s.data_sesiune >= NOW() AND r.status = 'Confirmată'
    ORDER BY s.data_sesiune LIMIT 5
");
$upcoming->execute([$uid]); $upcoming = $upcoming->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <div class="member-layout">
        <!-- SIDEBAR -->
        <?php include 'sidebar.php'; ?>

        <!-- CONTENT -->
        <div class="member-content">
            <div class="member-header">
                <h1>Bună ziua, <?= htmlspecialchars(explode(' ', $user['nume'])[0]) ?>! 👋</h1>
                <p>Iată un rezumat al activității tale la Art Fitness Club.</p>
            </div>

            <!-- STATS -->
            <div class="dashboard-stats">
                <div class="dash-stat">
                    <div class="dash-stat-icon">🏋️</div>
                    <div class="dash-stat-label">Total Rezervări</div>
                    <div class="dash-stat-value"><?= $rc ?></div>
                </div>
                <div class="dash-stat">
                    <div class="dash-stat-icon">⭐</div>
                    <div class="dash-stat-label">Recenzii lăsate</div>
                    <div class="dash-stat-value"><?= $rvc ?></div>
                </div>
                <div class="dash-stat" style="border-color:<?= $subscription ? 'var(--success)' : 'var(--danger)' ?>">
                    <div class="dash-stat-icon">🎫</div>
                    <div class="dash-stat-label">Abonament</div>
                    <div class="dash-stat-value" style="font-size:1.2rem;"><?= $subscription ? $subscription['tip_abonament'] : 'Fără' ?></div>
                </div>
                <div class="dash-stat">
                    <div class="dash-stat-icon">📅</div>
                    <div class="dash-stat-label">Sesiuni viitoare</div>
                    <div class="dash-stat-value"><?= count($upcoming) ?></div>
                </div>
            </div>

            <!-- ABONAMENT -->
            <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:var(--shadow);margin-bottom:24px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <h3 style="font-family:var(--font-main);font-weight:800;">Abonamentul tău</h3>
                    <a href="<?= SITE_URL ?>/member/subscription.php" class="btn btn-outline btn-sm">Gestionare</a>
                </div>
                <?php if ($subscription): ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;">
                    <div>
                        <div style="font-size:0.8rem;color:var(--gray);text-transform:uppercase;font-weight:600;">Tip</div>
                        <div style="font-weight:700;margin-top:4px;"><?= $subscription['tip_abonament'] ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.8rem;color:var(--gray);text-transform:uppercase;font-weight:600;">Preț</div>
                        <div style="font-weight:700;color:var(--primary);margin-top:4px;"><?= number_format($subscription['pret'],2) ?> MDL/lună</div>
                    </div>
                    <div>
                        <div style="font-size:0.8rem;color:var(--gray);text-transform:uppercase;font-weight:600;">Expiră</div>
                        <div style="font-weight:700;margin-top:4px;"><?= formatDate($subscription['data_expirare']) ?></div>
                    </div>
                    <div>
                        <div style="font-size:0.8rem;color:var(--gray);text-transform:uppercase;font-weight:600;">Status</div>
                        <div style="margin-top:4px;"><span class="status-badge status-activ"><?= $subscription['status'] ?></span></div>
                    </div>
                </div>
                <?php else: ?>
                <div style="text-align:center;padding:30px;background:var(--gray-light);border-radius:var(--radius-sm);">
                    <p style="color:var(--gray);margin-bottom:16px;">Nu ai un abonament activ momentan.</p>
                    <a href="<?= SITE_URL ?>/membre.php" class="btn btn-primary">Alege un abonament</a>
                </div>
                <?php endif; ?>
            </div>

            <!-- SESIUNI VIITOARE -->
            <div style="background:white;border-radius:var(--radius);padding:24px;box-shadow:var(--shadow);">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <h3 style="font-family:var(--font-main);font-weight:800;">Sesiuni viitoare</h3>
                    <a href="<?= SITE_URL ?>/member/reservations.php" class="btn btn-outline btn-sm">Toate rezervările</a>
                </div>
                <?php if (empty($upcoming)): ?>
                <div style="text-align:center;padding:30px;background:var(--gray-light);border-radius:var(--radius-sm);">
                    <p style="color:var(--gray);margin-bottom:16px;">Nu ai sesiuni programate.</p>
                    <a href="<?= SITE_URL ?>/programe.php" class="btn btn-primary">Rezervă o sesiune</a>
                </div>
                <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="schedule-table">
                        <thead><tr><th>Program</th><th>Data & Ora</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($upcoming as $u): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($u['nume_program']) ?></strong></td>
                                <td>📅 <?= formatDateTime($u['data_sesiune']) ?></td>
                                <td><span class="status-badge status-confirmata"><?= $u['status'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>