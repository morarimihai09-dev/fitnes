<?php
require_once 'includes/auth.php';
if (isLoggedIn()) redirect('/member/dashboard.php');

$pageTitle = 'Autentificare';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Token de securitate invalid.';
    } else {
        $email = sanitize($_POST['email'] ?? '');
        $pass  = $_POST['parola'] ?? '';
        if (loginUser($email, $pass)) {
            $redir = $_GET['redirect'] ?? '/member/dashboard.php';
            redirect($redir);
        } else {
            $error = 'Email sau parolă incorectă.';
            logAction(null, 'Autentificare eșuată - ' . $email);
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo-icon">💪</div>
                <h2>Bine ai revenit!</h2>
                <p>Autentifică-te la contul tău Art Fitness</p>
            </div>

            <?php if ($error): echo alertMessage('danger', $error); endif; ?>
            <?php if (isset($_GET['reset'])): echo alertMessage('success', 'Parola a fost resetată cu succes!'); endif; ?>

            <form method="POST" data-validate>
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="email@exemplu.md" autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="parola">Parolă</label>
                    <input type="password" id="parola" name="parola" class="form-control" required placeholder="Parola ta">
                    <div style="text-align:right;margin-top:6px;">
                        <a href="<?= SITE_URL ?>/recuperare-parola.php" style="font-size:0.85rem;color:var(--primary);">Am uitat parola</a>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="remember">
                        Ține-mă minte
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Autentificare</button>
            </form>

            <div class="auth-footer">
                Nu ai cont? <a href="<?= SITE_URL ?>/register.php">Înregistrează-te gratuit</a>
            </div>
        </div>

        <!-- Demo credentials -->
        <div style="background:rgba(255,255,255,0.1);border-radius:var(--radius);padding:16px;margin-top:16px;color:rgba(255,255,255,0.8);font-size:0.85rem;text-align:center;">
            <strong>Test Admin:</strong> admin@artfitness.md / password
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>