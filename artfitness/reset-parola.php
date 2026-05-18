<?php
require_once 'includes/auth.php';
$pageTitle = 'Resetare Parolă';
$token  = sanitize($_GET['token'] ?? '');
$error  = ''; $success = ''; $valid = false;
$db     = getDB();

if ($token) {
    $stmt = $db->prepare("SELECT user_id FROM users WHERE reset_token=? AND reset_token_expiry > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user) $valid = true; else $error = 'Token invalid sau expirat.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $valid) {
    $pass  = $_POST['parola'] ?? '';
    $pass2 = $_POST['parola2'] ?? '';
    if (strlen($pass) < 8) { $error = 'Parola trebuie să aibă minim 8 caractere.'; }
    elseif ($pass !== $pass2) { $error = 'Parolele nu coincid.'; }
    else {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $db->prepare("UPDATE users SET parola=?, reset_token=NULL, reset_token_expiry=NULL WHERE reset_token=?")
           ->execute([$hash, $token]);
        logAction($user['user_id'], 'Parolă resetată');
        $success = 'Parola a fost resetată cu succes!';
        $valid = false;
    }
}
include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo-icon">🔒</div>
                <h2>Resetare Parolă</h2>
            </div>

            <?php if ($error): echo alertMessage('danger', $error); endif; ?>
            <?php if ($success): echo alertMessage('success', $success); ?>
                <div style="text-align:center;margin-top:20px;">
                    <a href="<?= SITE_URL ?>/login.php" class="btn btn-primary">Autentifică-te</a>
                </div>
            <?php elseif ($valid): ?>
            <form method="POST" data-validate>
                <div class="form-group">
                    <label class="form-label">Parolă nouă *</label>
                    <input type="password" id="parola" name="parola" class="form-control" required placeholder="Min. 8 caractere">
                    <div class="pass-strength"><div class="pass-strength-bar" id="passStrengthBar"></div></div>
                    <span class="form-hint" id="passStrengthLabel"></span>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirmare parolă *</label>
                    <input type="password" name="parola2" class="form-control" required placeholder="Repetă parola">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Resetează Parola</button>
            </form>
            <?php elseif (!$success): ?>
            <div style="text-align:center;">
                <a href="<?= SITE_URL ?>/recuperare-parola.php" class="btn btn-primary">Solicită un link nou</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>