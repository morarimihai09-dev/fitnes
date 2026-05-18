<?php
require_once 'includes/auth.php';
$pageTitle = 'Servicii';
$db = getDB();
$services = $db->query("SELECT * FROM services ORDER BY service_id")->fetchAll();
$trainers = $db->query("SELECT * FROM trainers")->fetchAll();
include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Serviciile <span>Noastre</span></h1>
            <p>O gamă completă de servicii fitness pentru a-ți transforma corpul și stilul de viață.</p>
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Acasă</a>
                <span>&rsaquo;</span>
                <span>Servicii</span>
            </div>
        </div>
    </div>
</div>

<!-- SERVICII -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Ce oferim</div>
            <h2>Servicii de calitate</h2>
            <p>Fiecare serviciu este proiectat pentru a-ți maximiza rezultatele și confortul.</p>
        </div>
        <div class="cards-grid">
            <?php foreach ($services as $s): ?>
            <div class="service-card">
                <div class="service-card-img">
                    <img src="<?= htmlspecialchars($s['imagine']) ?>" alt="<?= htmlspecialchars($s['nume_serviciu']) ?>" loading="lazy">
                </div>
                <div class="service-card-body">
                    <h3><?= htmlspecialchars($s['nume_serviciu']) ?></h3>
                    <p><?= htmlspecialchars($s['descriere']) ?></p>
                    <div class="service-meta">
                        <span class="service-price"><?= number_format($s['pret'],2) ?> MDL / sesiune</span>
                        <span class="service-duration">⏱ <?= $s['durata'] ?> min</span>
                    </div>
                    <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-sm" style="margin-top:14px;width:100%;text-align:center;">Înscrie-te</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FACILITĂȚI -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Facilitățile clubului</div>
            <h2>Tot ce ai nevoie sub un singur acoperiș</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px;">
            <?php
            $facilities = [
                ['🏋️','Sală de Forță','Echipamente premium: bare, gantere, mașini de forță'],
                ['🧘','Studio Yoga','Sală dedicată yoga și meditație cu podea din lemn'],
                ['🚴','Cardio Zone','Biciclete, benzi de alergat, eliptice de ultimă generație'],
                ['🧖','Saună','Saună finslandeză și cu infraroșu pentru relaxare'],
                ['🚿','Vestiare','Vestiare spațioase cu dușuri și dulapuri individuale'],
                ['🥤','Bar Proteic','Smoothie-uri și shake-uri proteice după antrenament'],
                ['📱','App Fitness','Urmărește progresul și rezervă clase din telefon'],
                ['🅿️','Parcare Gratuită','Parcare amplă și gratuită pentru toți membrii'],
            ];
            foreach ($facilities as $f): ?>
            <div style="background:white;border-radius:var(--radius);padding:28px;box-shadow:var(--shadow);text-align:center;transition:var(--transition);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                <div style="font-size:3rem;margin-bottom:14px;"><?= $f[0] ?></div>
                <h3 style="font-family:var(--font-main);font-weight:700;margin-bottom:8px;font-size:1rem;"><?= $f[1] ?></h3>
                <p style="color:var(--gray);font-size:0.85rem;"><?= $f[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ANTRENORI -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Echipa</div>
            <h2>Antrenorii noștri certificați</h2>
            <p>Profesioniști cu experiență internațională dedicați succesului tău.</p>
        </div>
        <div class="trainers-grid">
            <?php foreach ($trainers as $t): ?>
            <div class="trainer-card">
                <div class="trainer-img">
                    <img src="<?= htmlspecialchars($t['imagine']) ?>" alt="<?= htmlspecialchars($t['nume']) ?>" loading="lazy">
                    <div class="trainer-overlay">
                        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary btn-sm">Contactează</a>
                    </div>
                </div>
                <div class="trainer-body">
                    <h3><?= htmlspecialchars($t['nume']) ?></h3>
                    <p class="trainer-spec"><?= htmlspecialchars($t['specializare']) ?></p>
                    <p class="trainer-exp">⭐ <?= $t['experienta'] ?> ani experiență</p>
                    <?php if ($t['descriere']): ?>
                    <p style="font-size:0.85rem;color:var(--gray);margin-top:10px;"><?= htmlspecialchars($t['descriere']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Vrei să încerci?</h2>
        <p>Prima vizită este gratuită! Vino și descoperă Art Fitness Club.</p>
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= SITE_URL ?>/register.php" class="btn btn-secondary btn-lg">Înscrie-te Gratuit</a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-lg">Programează Vizita</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>