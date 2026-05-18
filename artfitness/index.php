<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
$pageTitle = 'Acasă - Cel mai bun club de fitness din Moldova';
$db = getDB();

$services = $db->query("SELECT * FROM services LIMIT 6")->fetchAll();
$trainers = $db->query("SELECT * FROM trainers LIMIT 3")->fetchAll();
$reviews  = $db->query("SELECT r.*, u.nume FROM reviews r JOIN users u ON r.user_id=u.user_id ORDER BY r.data_adaugare DESC LIMIT 3")->fetchAll();
$programs = $db->query("SELECT fp.*, t.nume AS trainer_name FROM fitness_programs fp LEFT JOIN trainers t ON fp.antrenor_id=t.trainer_id WHERE fp.disponibilitate=1 LIMIT 3")->fetchAll();

include 'includes/header.php';
?>

<!-- SLIDER -->
<section class="hero-slider">
    <div class="slide active" style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1400')">
        <div class="slide-overlay"></div>
        <div class="container">
            <div class="slide-content">
                <span class="slide-badge">🔥 Ofertă Specială</span>
                <h1>Transformă-ți <span>Corpul</span> & Viața</h1>
                <p>Primul club de fitness premium din Chișinău cu echipamente de ultimă generație, antrenori profesioniști și programe personalizate.</p>
                <div class="slide-buttons">
                    <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-lg">Începe Acum</a>
                    <a href="<?= SITE_URL ?>/servicii.php" class="btn btn-outline btn-lg" style="color:white;border-color:white;">Servicii</a>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=1400')">
        <div class="slide-overlay"></div>
        <div class="container">
            <div class="slide-content">
                <span class="slide-badge">💪 Programe Fitness</span>
                <h1>Programe pentru <span>Orice</span> Nivel</h1>
                <p>HIIT, Yoga, Pilates, Aerobic, Antrenamente de Forță — găsești tot ce ai nevoie pentru un corp sănătos și puternic.</p>
                <div class="slide-buttons">
                    <a href="<?= SITE_URL ?>/programe.php" class="btn btn-primary btn-lg">Vezi Programe</a>
                    <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-lg" style="color:white;border-color:white;">Contact</a>
                </div>
            </div>
        </div>
    </div>
    <div class="slide" style="background-image:url('https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=1400')">
        <div class="slide-overlay"></div>
        <div class="container">
            <div class="slide-content">
                <span class="slide-badge">⭐ -30% Abonament</span>
                <h1>Abonament <span>Premium</span> la Preț Special</h1>
                <p>Înscrie-te acum și beneficiezi de 30% reducere la abonamentul Premium pentru primele 3 luni. Ofertă limitată!</p>
                <div class="slide-buttons">
                    <a href="<?= SITE_URL ?>/membre.php" class="btn btn-primary btn-lg">Vezi Prețuri</a>
                    <a href="<?= SITE_URL ?>/register.php" class="btn btn-outline btn-lg" style="color:white;border-color:white;">Înregistrare</a>
                </div>
            </div>
        </div>
    </div>

    <div class="slider-arrows">
        <button class="slider-arrow slider-prev" aria-label="Previous">&#8592;</button>
        <button class="slider-arrow slider-next" aria-label="Next">&#8594;</button>
    </div>
    <div class="slider-nav">
        <div class="slider-dot active"></div>
        <div class="slider-dot"></div>
        <div class="slider-dot"></div>
    </div>
</section>

<!-- STATS -->
<section class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" data-count="1200" data-suffix="+">0</div>
                <div class="stat-label">Membri Activi</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="15" data-suffix="+">0</div>
                <div class="stat-label">Antrenori Certificați</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="50" data-suffix="+">0</div>
                <div class="stat-label">Clase pe Săptămână</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="8" data-suffix="">0</div>
                <div class="stat-label">Ani de Experiență</div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICII -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Serviciile noastre</div>
            <h2>Tot ce ai nevoie</h2>
            <p>Oferim o gamă completă de servicii fitness pentru a te ajuta să îți atingi obiectivele.</p>
        </div>
        <div class="cards-grid">
            <?php foreach ($services as $s): ?>
            <div class="service-card">
                <div class="service-card-img">
                    <img src="<?= htmlspecialchars($s['imagine']) ?>" alt="<?= htmlspecialchars($s['nume_serviciu']) ?>" loading="lazy">
                </div>
                <div class="service-card-body">
                    <h3><?= htmlspecialchars($s['nume_serviciu']) ?></h3>
                    <p><?= htmlspecialchars(substr($s['descriere'],0,100)) ?>...</p>
                    <div class="service-meta">
                        <span class="service-price"><?= number_format($s['pret'],2) ?> MDL</span>
                        <span class="service-duration">⏱ <?= $s['durata'] ?> min</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:40px;">
            <a href="<?= SITE_URL ?>/servicii.php" class="btn btn-primary">Toate Serviciile</a>
        </div>
    </div>
</section>

<!-- WHY US -->
<section class="section section-alt">
    <div class="container">
        <div class="about-grid">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1549060279-7e168fcee0c2?w=800" alt="De ce noi" loading="lazy">
            </div>
            <div>
                <div class="section-tag">De ce Art Fitness?</div>
                <h2 style="font-family:var(--font-main);font-size:2.2rem;font-weight:900;text-transform:uppercase;margin-bottom:16px;">Excelenți în fiecare detaliu</h2>
                <p style="color:var(--gray);margin-bottom:30px;line-height:1.8;">Art Fitness Club este mai mult decât o sală de sport — este o comunitate dedicată transformării tale. Cu facilități de top, antrenori certificați și programe personalizate, îți oferim tot ce ai nevoie.</p>
                <div class="about-features">
                    <div class="about-feature"><h4>🏆 Echipamente Premium</h4><p>Investim constant în cele mai noi echipamente fitness.</p></div>
                    <div class="about-feature"><h4>👨‍🏫 Antrenori Certificați</h4><p>Echipa noastră are certificări internaționale.</p></div>
                    <div class="about-feature"><h4>📱 App Dedicat</h4><p>Urmărește progresul și rezervă clase online.</p></div>
                    <div class="about-feature"><h4>🧖 Facilități SPA</h4><p>Saună, vestiare moderne și zone de relaxare.</p></div>
                </div>
                <a href="<?= SITE_URL ?>/despre.php" class="btn btn-primary" style="margin-top:30px;">Despre noi</a>
            </div>
        </div>
    </div>
</section>

<!-- PROGRAME -->
<section class="section section-dark">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Programele noastre</div>
            <h2>Alege programul tău</h2>
            <p style="color:rgba(255,255,255,0.6);">Programe pentru toate nivelele, de la începători la avansați.</p>
        </div>
        <div class="cards-grid">
            <?php foreach ($programs as $p): ?>
            <div class="program-card">
                <span class="program-badge <?= $p['tip_program']==='Grup'?'badge-grup':'badge-individual' ?>"><?= $p['tip_program'] ?></span>
                <h3><?= htmlspecialchars($p['nume_program']) ?></h3>
                <p><?= htmlspecialchars(substr($p['descriere'],0,120)) ?>...</p>
                <?php if ($p['trainer_name']): ?>
                <p style="font-size:0.85rem;color:var(--primary);">👤 <?= htmlspecialchars($p['trainer_name']) ?></p>
                <?php endif; ?>
                <div class="program-footer">
                    <span class="program-price"><?= number_format($p['pret'],2) ?> MDL</span>
                    <span class="program-cap">👥 Max <?= $p['capacitate_maxima'] ?> pers.</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:40px;">
            <a href="<?= SITE_URL ?>/programe.php" class="btn btn-primary">Toate Programele</a>
        </div>
    </div>
</section>

<!-- ANTRENORI -->
<?php if (!empty($trainers)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Echipa noastră</div>
            <h2>Antrenorii noștri</h2>
            <p>Profesioniști dedicați care te vor ghida spre obiectivele tale.</p>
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
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- TESTIMONIALE -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Testimoniale</div>
            <h2>Ce spun membrii noștri</h2>
            <p>Succesul lor este motivul pentru care facem asta.</p>
        </div>
        <?php if (!empty($reviews)): ?>
        <div class="testimonials-grid">
            <?php foreach ($reviews as $r): ?>
            <div class="testimonial-card">
                <div class="testimonial-stars"><?= generateStars($r['rating']) ?></div>
                <p class="testimonial-text">"<?= htmlspecialchars($r['comentariu']) ?>"</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/50?u=<?= $r['user_id'] ?>" alt="<?= htmlspecialchars($r['nume']) ?>">
                    <div class="testimonial-info">
                        <strong><?= htmlspecialchars($r['nume']) ?></strong>
                        <span>Membru Art Fitness</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <!-- Testimoniale statice dacă nu există în DB -->
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Art Fitness Club a schimbat complet stilul meu de viață. Antrenorii sunt incredibili și atmosfera te motivează."</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/50?img=20" alt="Ana M.">
                    <div class="testimonial-info"><strong>Ana M.</strong><span>Membră Premium</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"Cele mai bune echipamente din Chișinău și antrenori profesioniști. Recomand cu toată încrederea!"</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/50?img=11" alt="Ion P.">
                    <div class="testimonial-info"><strong>Ion P.</strong><span>Membru VIP</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★☆</div>
                <p class="testimonial-text">"Clasele de yoga sunt fantastice! Maria este o instructoare extraordinară. Mă simt transformată."</p>
                <div class="testimonial-author">
                    <img src="https://i.pravatar.cc/50?img=47" alt="Elena S.">
                    <div class="testimonial-info"><strong>Elena S.</strong><span>Membră Basic</span></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2>Gata să începi?</h2>
        <p>Alătură-te celor peste 1.200 de membri satisfăcuți și transformă-ți viața astăzi!</p>
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= SITE_URL ?>/register.php" class="btn btn-secondary btn-lg">Înregistrare Gratuită</a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-lg">Contactează-ne</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>