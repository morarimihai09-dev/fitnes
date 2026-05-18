<?php
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Profilul meu';
$db  = getDB();
$uid = $_SESSION['user_id'];
$user = $db->prepare("SELECT * FROM users WHERE user_id = ?");
$user->execute([$uid]); $user = $user->fetch();
$msg = ''; $type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_profile') {
        $nume = sanitize($_POST['nume'] ?? '');
        $tel  = sanitize($_POST['telefon'] ?? '');
        $dn   = sanitize($_POST['data_nasterii'] ?? '');
        $gen  = sanitize($_POST['gen'] ?? '');
        $db->prepare("UPDATE users SET nume=?,telefon=?,data_nasterii=?,gen=? WHERE user_id=?")
           ->execute([$nume,$tel,$dn,$gen,$uid]);
        $_SESSION['user_name'] = $nume;
        $msg = 'Profilul a fost actualizat!'; $type = 'success';
        $user['nume'] = $nume; $user['telefon'] = $tel;
    } elseif ($action === 'change_password') {
        $old  = $_POST['parola_veche'] ?? '';
        $new  = $_POST['parola_noua'] ?? '';
        $new2 = $_POST['parola_noua2'] ?? '';
        if (!password_verify($old, $user['parola'])) {
            $msg = 'Parola curentă este incorectă.'; $type = 'danger';
        } elseif (strlen($new) < 8) {
            $msg = 'Parola nouă trebuie să aibă minim 8 caractere.'; $type = 'danger';
        } elseif ($new !== $new2) {
            $msg = 'Parolele noi nu coincid.'; $type = 'danger';
        } else {
            $hash = password_hash($new, PASSWORD_BCRYPT);
            $db->prepare("UPDATE users SET parola=? WHERE user_id=?")->execute([$hash,$uid]);
            logAction($uid, 'Schimbare parolă');
            $msg = 'Parola a fost schimbată cu succes!'; $type = 'success';
        }
    }
}
include '../includes/header.php';
?>
<div class="container">
    <div class="member-layout">
        <?php include 'sidebar.php'; ?>
        <div class="member-content">
            <div class="member-header">
                <h1>Profilul <span style="color:var(--primary)">Meu</span></h1>
                <p>Gestionează informațiile personale și parola.</p>
            </div>

            <?php if ($msg): echo alertMessage($type, $msg); endif; ?>

            <div style="display:grid;gap:24px;">
                <!-- PROFIL -->
                <div style="background:white;border-radius:var(--radius);padding:32px;box-shadow:var(--shadow);">
                    <h3 style="font-family:var(--font-main);font-weight:800;margin-bottom:24px;padding-bottom:14px;border-bottom:2px solid var(--border);">📋 Informații personale</h3>
                    <form method="POST" data-validate>
                        <input type="hidden" name="action" value="update_profile">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Nume Complet</label>
                                <input type="text" name="nume" class="form-control" value="<?= htmlspecialchars($user['nume']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email (nu se poate modifica)</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f5f5f5;">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Telefon</label>
                                <input type="tel" name="telefon" class="form-control" value="<?= htmlspecialchars($user['telefon'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Data nașterii</label>
                                <input type="date" name="data_nasterii" class="form-control" value="<?= $user['data_nasterii'] ?? '' ?>" max="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gen</label>
                            <select name="gen" class="form-control">
                                <?php foreach (['Masculin','Feminin','Altul'] as $g): ?>
                                <option value="<?= $g ?>" <?= $user['gen']===$g?'selected':'' ?>><?= $g ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Înregistrat la</label>
                            <input type="text" class="form-control" value="<?= formatDateTime($user['data_inregistrare']) ?>" disabled style="background:#f5f5f5;">
                        </div>
                        <button type="submit" class="btn btn-primary">💾 Salvează modificările</button>
                    </form>
                </div>

                <!-- PAROLĂ -->
                <div style="background:white;border-radius:var(--radius);padding:32px;box-shadow:var(--shadow);">
                    <h3 style="font-family:var(--font-main);font-weight:800;margin-bottom:24px;padding-bottom:14px;border-bottom:2px solid var(--border);">🔐 Schimbă parola</h3>
                    <form method="POST" data-validate>
                        <input type="hidden" name="action" value="change_password">
                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                        <div class="form-group">
                            <label class="form-label">Parola curentă</label>
                            <input type="password" name="parola_veche" class="form-control" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Parola nouă</label>
                                <input type="password" id="parola" name="parola_noua" class="form-control" required placeholder="Min. 8 caractere">
                                <div class="pass-strength"><div class="pass-strength-bar" id="passStrengthBar"></div></div>
                                <span class="form-hint" id="passStrengthLabel"></span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Confirmare parolă nouă</label>
                                <input type="password" name="parola_noua2" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-secondary">🔑 Schimbă parola</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>