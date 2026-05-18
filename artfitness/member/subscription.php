<?php
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Abonamentul meu';
$db  = getDB();
$uid = $_SESSION['user_id'];
$msg = ''; $type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    $tip   = $_POST['tip_abonament'] ?? 'Basic';
    $priceMap = ['Basic'=>499.00,'Premium'=>799.00,'VIP'=>1299.00];
    $pret  = $priceMap[$tip] ?? 499.00;
    $start = date('Y-m-d');
    $end   = date('Y-m-d', strtotime('+1 month'));

    // Dezactivare abonament vechi
    $db->prepare("UPDATE subscriptions SET status='Expirat' WHERE user_id=? AND status='Activ'")->execute([$uid]);
    // Creare abonament nou
    $db->prepare("INSERT INTO subscriptions (user_id,tip_abonament,pret,data_start,data_expirare,status) VALUES (?,?,?,?,?,'Activ')")
       ->execute([$uid,$tip,$pret,$start,$end]);
    $msg = "Abonamentul {$tip} a fost activat cu succes!"; $type = 'success';
}

$sub  = getActiveSubscription($uid);
$history = $db->prepare("SELECT * FROM subscriptions WHERE user_id=? ORDER BY data_start DESC");
$history->execute([$uid]); $history = $history->fetchAll();

include '../includes/header.php';
?>
<div class="container">
    <div class="member-layout">
        <?php include 'sidebar.php'; ?>
        <div class="member-content">
            <div class="member-header">
                <h1>Abonamentul <span style="color:var(--primary)">Meu</span></h1>
                <p>Gestionează abonamentul și vizualizează istoricul.</p>
            </div>

            <?php if ($msg): echo alertMessage($type, $msg); endif; ?>

            <!-- ABONAMENT CURENT -->
            <div style="background:white;border-radius:var(--radius);padding:32px;box-shadow:var(--shadow);margin-bottom:24px;">
                <h3 style="font-family:var(--font-main);font-weight:800;margin-bottom:20px;">Abonament curent</h3>
                <?php if ($sub): ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:20px;padding:24px;background:rgba(45,198,83,0.05);border-radius:var(--radius-sm);border:2px solid rgba(45,198,83,0.2);">
                    <div><div style="font-size:0.8rem;color:var(--gray);font-weight:700;">TIP</div><div style="font-weight:900;font-family:var(--font-main);font-size:1.3rem;margin-top:4px;"><?= $sub['tip_abonament'] ?></div></div>
                    <div><div style="font-size:0.8rem;color:var(--gray);font-weight:700;">PREȚ</div><div style="font-weight:700;color:var(--primary);font-size:1.1rem;margin-top:4px;"><?= number_format($sub['pret'],2) ?> MDL</div></div>
                    <div><div style="font-size:0.8rem;color:var(--gray);font-weight:700;">START</div><div style="font-weight:700;margin-top:4px;"><?= formatDate($sub['data_start']) ?></div></div>
                    <div><div style="font-size:0.8rem;color:var(--gray);font-weight:700;">EXPIRĂ</div><div style="font-weight:700;margin-top:4px;"><?= formatDate($sub['data_expirare']) ?></div></div>
                    <div><div style="font-size:0.8rem;color:var(--gray);font-weight:700;">STATUS</div><div style="margin-top:4px;"><span class="status-badge status-activ"><?= $sub['status'] ?></span></div></div>
                </div>
                <?php else: ?>
                <p style="color:var(--gray);">Nu ai un abonament activ.</p>
                <?php endif; ?>
            </div>

            <!-- CUMPĂRARE -->
            <div style="background:white;border-radius:var(--radius);padding:32px;box-shadow:var(--shadow);margin-bottom:24px;">
                <h3 style="font-family:var(--font-main);font-weight:800;margin-bottom:20px;">Activează un abonament nou</h3>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:20px;">
                        <?php foreach ([['Basic','499','🥉'],['Premium','799','🥈'],['VIP','1299','🥇']] as $plan): ?>
                        <label style="cursor:pointer;">
                            <input type="radio" name="tip_abonament" value="<?= $plan[0] ?>" style="display:none;" id="plan_<?= $plan[0] ?>">
                            <div class="plan-select" onclick="document.getElementById('plan_<?= $plan[0] ?>').checked=true;this.closest('.member-content').querySelectorAll('.plan-select').forEach(e=>e.style.borderColor='var(--border)');this.style.borderColor='var(--primary)'"
                                style="border:2px solid var(--border);border-radius:var(--radius-sm);padding:20px;text-align:center;transition:var(--transition);">
                                <div style="font-size:2rem;"><?= $plan[2] ?></div>
                                <div style="font-family:var(--font-main);font-weight:800;margin:8px 0;"><?= $plan[0] ?></div>
                                <div style="color:var(--primary);font-weight:900;font-family:var(--font-main);"><?= $plan[1] ?> MDL/lună</div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">🎫 Activează Abonament</button>
                </form>
            </div>

            <!-- ISTORIC -->
            <div style="background:white;border-radius:var(--radius);padding:32px;box-shadow:var(--shadow);">
                <h3 style="font-family:var(--font-main);font-weight:800;margin-bottom:20px;">Istoricul abonamentelor</h3>
                <?php if (empty($history)): ?>
                <p style="color:var(--gray);">Nu există abonamente în istoric.</p>
                <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="schedule-table">
                        <thead><tr><th>Tip</th><th>Preț</th><th>Perioadă</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?= $h['tip_abonament'] ?></td>
                                <td><?= number_format($h['pret'],2) ?> MDL</td>
                                <td><?= formatDate($h['data_start']) ?> → <?= formatDate($h['data_expirare']) ?></td>
                                <td><span class="status-badge status-<?= strtolower($h['status']) ?>"><?= $h['status'] ?></span></td>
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