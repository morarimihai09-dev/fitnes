<?php
require_once 'includes/auth.php';
if (isLoggedIn()) redirect('/member/dashboard.php');

$pageTitle = 'Înregistrare';
$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token de securitate invalid.';
    } else {
        $db   = getDB();
        $nume = sanitize($_POST['nume'] ?? '');
        $email= sanitize($_POST['email'] ?? '');
        $tel  = sanitize($_POST['telefon'] ?? '');
        $dn   = sanitize($_POST['data_nasterii'] ?? '');
        $gen  = sanitize($_POST['gen'] ?? '');
        $pass = $_POST['parola'] ?? '';
        $pass2= $_POST['parola2'] ?? '';

        if (empty($nume)) $errors[] = 'Numele este obligatoriu.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalid.';
        if (strlen($pass) < 8) $errors[] = 'Parola trebuie să aibă minim 8 caractere.';
        if ($pass !== $pass2) $errors[] = 'Parolele nu coincid.';
        if (!in_array($gen, ['Masculin','Feminin','Altul'])) $errors[] = 'Gen invalid.';

        if (empty($errors)) {
            $stmt = $db->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = 'Acest email este deja înregistrat.';
            } else {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                $stmt = $db->prepare("INSERT INTO users (nume,email,parola,telefon,data_nasterii,gen) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$nume,$email,$hash,$tel,$dn,$gen]);
                $uid = $db->lastInsertId();
                logAction($uid, 'Înregistrare cont');
                $_SESSION['user_id']   = $uid;
                $_SESSION['user_name'] = $nume;
                $_SESSION['user_email']= $email;
                $_SESSION['rol']       = 'membru';
                redirect('/member/dashboard.php');
            }
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container" style="max-width:560px">
        <div class="auth-card">
            <div class="auth-header">
                <div class="logo-icon">💪</div>
                <h2>Înregistrare</h2>
                <p>Creează-ți contul și devino membru Art Fitness</p>
            </div>

            <?php foreach ($errors as $e): echo alertMessage('danger', $e); endforeach; ?>

            <form method="POST" data-validate>
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="nume">Nume Complet *</label>
                        <input type="text" id="nume" name="nume" class="form-control" required
                            value="<?= htmlspecialchars($_POST['nume'] ?? '') ?>" placeholder="Ion Popescu">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="ion@example.md">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="telefon">Telefon</label>
                        <input type="tel" id="telefon" name="telefon" class="form-control"
                            value="<?= htmlspecialchars($_POST['telefon'] ?? '') ?>" placeholder="+373 69 000 000">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="data_nasterii">Data nașterii</label>
                        <input type="date" id="data_nasterii" name="data_nasterii" class="form-control"
                            value="<?= htmlspecialchars($_POST['data_nasterii'] ?? '') ?>" max="<?= date('Y-m-d') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="gen">Gen *</label>
                    <select id="gen" name="gen" class="form-control" required>
                        <option value="">Selectează...</option>
                        <option value="Masculin" <?= ($_POST['gen']??'')==='Masculin'?'selected':'' ?>>Masculin</option>
                        <option value="Feminin"  <?= ($_POST['gen']??'')==='Feminin'?'selected':'' ?>>Feminin</option>
                        <option value="Altul"    <?= ($_POST['gen']??'')==='Altul'?'selected':'' ?>>Prefer să nu specific</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="parola">Parolă *</label>
                        <input type="password" id="parola" name="parola" class="form-control" required placeholder="Min. 8 caractere">
                        <div class="pass-strength"><div class="pass-strength-bar" id="passStrengthBar"></div></div>
                        <span class="form-hint" id="passStrengthLabel"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="parola2">Confirmare parolă *</label>
                        <input type="password" id="parola2" name="parola2" class="form-control" required placeholder="Repetă parola">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="acord" required>
                        Sunt de acord cu <a href="<?= SITE_URL ?>/termeni.php" target="_blank">Termenii și condițiile</a>
                        și <a href="<?= SITE_URL ?>/confidentialitate.php" target="_blank">Politica de confidențialitate</a>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Creează Cont</button>
            </form>

            <div class="auth-footer">
                Ai deja cont? <a href="<?= SITE_URL ?>/login.php">Autentifică-te</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>