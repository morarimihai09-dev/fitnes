<?php
require_once 'includes/auth.php';
$pageTitle = 'Despre noi';
$db = getDB();
$trainers = $db->query("SELECT * FROM trainers")->fetchAll();
include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Despre <span>Art Fitness Club</span></h1>
            <p>Povestea noastră, valorile și echipa care face totul posibil.</p>
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Acasă</a>
                <span>&rsaquo;</span><span>Despre noi</span>
            </div>
        </div>
    </div>
</div>

<!-- POVESTEA NOASTRĂ -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800" alt="Art Fitness Club" loading="lazy">
            </div>
            <div>
                <div class="section-tag">Povestea noastră</div>
                <h2 style="font-family:var(--font-main);font-size:2.2rem;font-weight:900;text-transform:uppercase;margin-bottom:20px;">Pasionați de fitness din 2016</h2>
                <p style="color:var(--gray);line-height:1.8;margin-bottom:16px;">Art Fitness Club a luat naștere în 2016 din dorința de a oferi Chișinăului un club de fitness cu adevărat premium, unde fiecare detaliu contează — de la echipamentele de ultimă generație până la atmosfera motivantă și echipa profesionistă.</p>
                <p style="color:var(--gray);line-height:1.8;margin-bottom:16px;">În cei 8 ani de activitate, am crescut de la o sală modestă la unul dintre cele mai mari și mai bine dotate centre fitness din Republica Moldova, cu peste 1.200 de membri activi și o echipă de 15 antrenori certificați internațional.</p>
                <p style="color:var(--gray);line-height:1.8;margin-bottom:30px;">Misiunea noastră este simplă: să ajutăm fiecare persoană să își atingă potențialul maxim de sănătate și fitness, într-un mediu primitor, motivant și profesionist.</p>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="padding:20px;background:rgba(230,57,70,0.05);border-radius:var(--radius-sm);border-left:4px solid var(--primary);">
                        <div style="font-family:var(--font-main);font-size:2rem;font-weight:900;color:var(--primary);">2016</div>
                        <div style="font-size:0.85rem;color:var(--gray);">Anul înființării</div>
                    </div>
                    <div style="padding:20px;background:rgba(230,57,70,0.05);border-radius:var(--radius-sm);border-left:4px solid var(--primary);">
                        <div style="font-family:var(--font-main);font-size:2rem;font-weight:900;color:var(--primary);">2000m²</div>
                        <div style="font-size:0.85rem;color:var(--gray);">Suprafața clubului</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VALORI -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Valorile noastre</div>
            <h2>Principii care ne ghidează</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:30px;">
            <?php
            $values = [
                ['🎯','Excelență','Ne angajăm să oferim cele mai înalte standarde în tot ceea ce facem.'],
                ['🤝','Comunitate','Construim o comunitate unită de oameni cu aceleași obiective.'],
                ['💡','Inovație','Investim constant în echipamente și metode moderne de antrenament.'],
                ['❤️','Pasiune','Facem acest lucru pentru că îl iubim și vrem să o transmitem și vouă.'],
            ];
            foreach ($values as $v): ?>
            <div style="text-align:center;padding:36px 28px;background:white;border-radius:var(--radius);box-shadow:var(--shadow);">
                <div style="font-size:3rem;margin-bottom:16px;"><?= $v[0] ?></div>
                <h3 style="font-family:var(--font-main);font-weight:800;margin-bottom:12px;"><?= $v[1] ?></h3>
                <p style="color:var(--gray);font-size:0.9rem;"><?= $v[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ECHIPA -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Echipa noastră</div>
            <h2>Antrenorii Art Fitness</h2>
            <p>Profesioniști certificați dedicați succesului tău.</p>
        </div>
        <div class="trainers-grid">
            <?php foreach ($trainers as $t): ?>
            <div class="trainer-card">
                <div class="trainer-img">
                    <img src="<?= htmlspecialchars($t['imagine']) ?>" alt="<?= htmlspecialchars($t['nume']) ?>" loading="lazy">
                    <div class="trainer-overlay">
                        <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary btn-sm">Programează</a>
                    </div>
                </div>
                <div class="trainer-body">
                    <h3><?= htmlspecialchars($t['nume']) ?></h3>
                    <p class="trainer-spec"><?= htmlspecialchars($t['specializare']) ?></p>
                    <p class="trainer-exp">⭐ <?= $t['experienta'] ?> ani experiență</p>
                    <?php if ($t['descriere']): ?>
                    <p style="font-size:0.85rem;color:var(--gray);margin-top:10px;"><?= htmlspecialchars($t['descriere']) ?></p>
                    <?php endif; ?>
                    <p style="margin-top:8px;font-size:0.85rem;">📞 <?= htmlspecialchars($t['telefon']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Hai să ne cunoaștem!</h2>
        <p>Vino la o vizită gratuită și descoperă clubul de fitness al viitorului.</p>
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= SITE_URL ?>/register.php" class="btn btn-secondary btn-lg">Devino Membru</a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-lg">Contactează-ne</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>