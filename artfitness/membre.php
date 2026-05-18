<?php
require_once 'includes/auth.php';
$pageTitle = 'Membre & Abonamente';
include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Abonamente <span>Fitness</span></h1>
            <p>Alege planul potrivit pentru tine și începe transformarea azi.</p>
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Acasă</a>
                <span>&rsaquo;</span><span>Membre</span>
            </div>
        </div>
    </div>
</div>

<!-- PRICING -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Prețuri</div>
            <h2>Alege planul tău</h2>
            <p>Planuri flexibile pentru orice buget și obiectiv fitness.</p>
        </div>
        <div class="pricing-grid">
            <!-- BASIC -->
            <div class="pricing-card">
                <div class="pricing-icon">🥉</div>
                <div class="pricing-name">Basic</div>
                <div class="pricing-price">499</div>
                <div class="pricing-period">MDL / lună</div>
                <ul class="pricing-features">
                    <li><span class="check">✓</span> Acces sală de forță</li>
                    <li><span class="check">✓</span> Zona cardio</li>
                    <li><span class="check">✓</span> Vestiare & dușuri</li>
                    <li><span class="check">✓</span> 2 clase de grup/lună</li>
                    <li><span class="cross">✗</span> Antrenor personal</li>
                    <li><span class="cross">✗</span> Saună</li>
                    <li><span class="cross">✗</span> Program nutrițional</li>
                    <li><span class="cross">✗</span> Acces 24/7</li>
                </ul>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-outline btn-block">Alege Basic</a>
            </div>

            <!-- PREMIUM -->
            <div class="pricing-card featured">
                <div class="pricing-badge">⭐ Cel mai popular</div>
                <div class="pricing-icon">🥈</div>
                <div class="pricing-name">Premium</div>
                <div class="pricing-price">799</div>
                <div class="pricing-period">MDL / lună</div>
                <ul class="pricing-features">
                    <li><span class="check">✓</span> Acces sală de forță</li>
                    <li><span class="check">✓</span> Zona cardio</li>
                    <li><span class="check">✓</span> Vestiare & dușuri</li>
                    <li><span class="check">✓</span> Clase nelimitate de grup</li>
                    <li><span class="check">✓</span> 2 sesiuni antrenor/lună</li>
                    <li><span class="check">✓</span> Acces saună</li>
                    <li><span class="cross">✗</span> Program nutrițional</li>
                    <li><span class="cross">✗</span> Acces 24/7</li>
                </ul>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-block">Alege Premium</a>
            </div>

            <!-- VIP -->
            <div class="pricing-card">
                <div class="pricing-icon">🥇</div>
                <div class="pricing-name">VIP</div>
                <div class="pricing-price">1299</div>
                <div class="pricing-period">MDL / lună</div>
                <ul class="pricing-features">
                    <li><span class="check">✓</span> Acces sală de forță</li>
                    <li><span class="check">✓</span> Zona cardio</li>
                    <li><span class="check">✓</span> Vestiare & dușuri</li>
                    <li><span class="check">✓</span> Clase nelimitate de grup</li>
                    <li><span class="check">✓</span> Antrenor personal dedicat</li>
                    <li><span class="check">✓</span> Acces saună nelimitat</li>
                    <li><span class="check">✓</span> Program nutrițional</li>
                    <li><span class="check">✓</span> Acces 24/7</li>
                </ul>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-secondary btn-block">Alege VIP</a>
            </div>
        </div>

        <!-- NOTĂ -->
        <div style="text-align:center;margin-top:40px;padding:24px;background:var(--gray-light);border-radius:var(--radius);">
            <p style="color:var(--gray);font-size:0.9rem;">
                💡 <strong>Notă:</strong> Toate prețurile includ TVA. Abonamentele se pot achiziționa la recepție sau online după înregistrare.
                Prima vizită este <strong>gratuită</strong>! <a href="<?= SITE_URL ?>/contact.php">Contactează-ne</a> pentru detalii.
            </p>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Întrebări frecvente</div>
            <h2>FAQ</h2>
        </div>
        <div style="max-width:800px;margin:0 auto;">
            <?php
            $faqs = [
                ['Cum mă înscriu ca membru?', 'Te poți înscrie online prin butonul "Înregistrare" sau poți veni direct la club. Prima vizită este gratuită!'],
                ['Pot îngheța abonamentul?', 'Da, poți îngheța abonamentul pentru maximum 30 de zile pe an, cu notificare prealabilă de 3 zile.'],
                ['Există contract pe termen lung?', 'Nu! Oferim abonamente lunare fără contract pe termen lung. Poți anula oricând.'],
                ['Cum rezerv o clasă?', 'Poți rezerva direct din contul tău online sau la recepție. Rezervările se pot face cu 24h înainte.'],
                ['Ce se întâmplă dacă nu pot veni la o clasă?', 'Poți anula rezervarea cu minimum 2 ore înainte fără penalizări.'],
                ['Există reduceri pentru studenți sau seniori?', 'Da! Oferim reduceri de 20% pentru studenți și 15% pentru persoane de peste 65 de ani. Prezentarea unui document valid este necesară.'],
            ];
            foreach ($faqs as $i => $faq): ?>
            <details style="background:white;border-radius:var(--radius-sm);padding:20px;margin-bottom:12px;box-shadow:var(--shadow);cursor:pointer;">
                <summary style="font-weight:700;color:var(--dark);font-family:var(--font-main);list-style:none;display:flex;justify-content:space-between;align-items:center;">
                    <?= $faq[0] ?>
                    <span style="color:var(--primary);font-size:1.3rem;">+</span>
                </summary>
                <p style="margin-top:12px;color:var(--gray);line-height:1.7;"><?= $faq[1] ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Alătură-te comunității noastre!</h2>
        <p>Peste 1.200 de membri mulțumiți te așteaptă la Art Fitness Club.</p>
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= SITE_URL ?>/register.php" class="btn btn-secondary btn-lg">Înscrie-te Acum</a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-lg">Contactează-ne</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>