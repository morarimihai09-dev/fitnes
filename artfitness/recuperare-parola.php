<?php
require_once 'includes/auth.php';
$pageTitle = 'Recuperare parolă';
$msg = ''; $type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $msg = 'Token invalid.'; $type = 'danger';
    } else {
        $email = sanitize($_POST['email'] ?? '');
        $db    = getDB();
        $stmt  = $db->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user) {
            $token   = bin2hex(random_bytes(32));
            $expiry  = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $db->prepare("UPDATE users SET reset_token=?, reset_token_expiry=? WHERE email=?")
               ->execute([$token, $expiry, $email]);
            $link = SITE_URL . "/reset-parola.php?token=$token";
            // In productie: trimite email. Acum afisam link-ul.
            $msg  = "Link-ul de resetare: <a href='$link'>$link</a><br><small>Valid 1 oră.</small>";
            $type = 'info';
            logAction($user['user_id'], 'Cerere resetare parolă');
        } else {
            $msg = 'Dacă emailul există, vei primi instrucțiuni de resetare.';
            $type = 'info';
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo-icon">🔑</div>
                <h2>Recuperare Parolă</h2>
                <p>Introdu adresa de email și îți trimitem instrucțiuni de resetare.</p>
            </div>

            <?php if ($msg): echo alertMessage($type, $msg); endif; ?>

            <form method="POST" data-validate>
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                <div class="form-group">
                    <label class="form-label" for="email">Adresa de Email</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="email@exemplu.md">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Trimite Link de Resetare</button>
            </form>

            <div class="auth-footer">
                <a href="<?= SITE_URL ?>/login.php">← Înapoi la autentificare</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>