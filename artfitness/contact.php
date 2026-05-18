<?php
require_once 'includes/auth.php';
$pageTitle = 'Contact';
$msg = ''; $type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $msg = 'Token invalid.'; $type = 'danger';
    } else {
        $db   = getDB();
        $nume = sanitize($_POST['nume'] ?? '');
        $email= sanitize($_POST['email'] ?? '');
        $tel  = sanitize($_POST['telefon'] ?? '');
        $mesaj= sanitize($_POST['mesaj'] ?? '');
        $uid  = isLoggedIn() ? $_SESSION['user_id'] : null;

        if (empty($nume) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($mesaj)) {
            $msg = 'Completați toate câmpurile obligatorii.'; $type = 'danger';
        } else {
            $stmt = $db->prepare("INSERT INTO contact_requests (user_id,nume,email,telefon,mesaj) VALUES (?,?,?,?,?)");
            $stmt->execute([$uid, $nume, $email, $tel, $mesaj]);
            $msg  = 'Mesajul a fost trimis! Vă vom contacta în cel mai scurt timp.';
            $type = 'success';
        }
    }
}
include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Contactează-<span>ne</span></h1>
            <p>Suntem mereu disponibili pentru întrebările și solicitările tale.</p>
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Acasă</a>
                <span>&rsaquo;</span><span>Contact</span>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- FORMULAR -->
            <div>
                <h3 style="font-family:var(--font-main);font-size:1.5rem;font-weight:800;margin-bottom:8px;">Trimite-ne un mesaj</h3>
                <p style="color:var(--gray);margin-bottom:28px;">Completați formularul și vă vom răspunde în maximum 24 de ore.</p>

                <?php if ($msg): echo alertMessage($type, $msg); endif; ?>

                <form method="POST" data-validate>
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nume *</label>
                            <input type="text" name="nume" class="form-control" required
                                value="<?= htmlspecialchars(isLoggedIn() ? $_SESSION['user_name'] : '') ?>" placeholder="Numele tău">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required
                                value="<?= htmlspecialchars(isLoggedIn() ? $_SESSION['user_email'] : '') ?>" placeholder="email@exemplu.md">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Telefon</label>
                        <input type="tel" name="telefon" class="form-control" placeholder="+373 69 000 000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subiect</label>
                        <select name="subiect" class="form-control">
                            <option>Informații despre abonamente</option>
                            <option>Rezervare vizită</option>
                            <option>Antrenament personal</option>
                            <option>Feedback</option>
                            <option>Altele</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mesaj *</label>
                        <textarea name="mesaj" class="form-control" rows="5" required placeholder="Scrie mesajul tău..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">📨 Trimite Mesajul</button>
                </form>
            </div>

            <!-- INFO CONTACT -->
            <div>
                <div class="contact-info">
                    <h3>Informații de contact</h3>
                    <div class="contact-item">
                        <div class="contact-item-icon">📍</div>
                        <div class="contact-item-text">
                            <strong>Adresă</strong>
                            <p>Str. Fitness 12, Chișinău<br>Republica Moldova, MD-2001</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon">📞</div>
                        <div class="contact-item-text">
                            <strong>Telefon</strong>
                            <a href="tel:+37322123456">+373 22 123 456</a><br>
                            <a href="tel:+37369123456">+373 69 123 456</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon">📧</div>
                        <div class="contact-item-text">
                            <strong>Email</strong>
                            <a href="mailto:contact@artfitness.md">contact@artfitness.md</a><br>
                            <a href="mailto:admin@artfitness.md">admin@artfitness.md</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-item-icon">🕐</div>
                        <div class="contact-item-text">
                            <strong>Orar de funcționare</strong>
                            <p>Luni – Vineri: 06:00 – 22:00<br>
                            Sâmbătă: 08:00 – 20:00<br>
                            Duminică: 08:00 – 18:00</p>
                        </div>
                    </div>
                </div>

                <!-- HARTĂ -->
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d87015.32985424847!2d28.793264!3d47.024512!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40c97c3628b769a1%3A0x37d1d6305749dd3e!2zQ2hpyZ9pbsSDdSwgTW9sZG92YQ!5e0!3m2!1sro!2smd!4v1234567890"
                        width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="Locația Art Fitness Club">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>