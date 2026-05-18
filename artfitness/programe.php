<?php
require_once 'includes/auth.php';
$pageTitle = 'Programe Fitness';
$db = getDB();

$programs = $db->query("
    SELECT fp.*, t.nume AS trainer_name, t.imagine AS trainer_img, t.specializare
    FROM fitness_programs fp
    LEFT JOIN trainers t ON fp.antrenor_id = t.trainer_id
    WHERE fp.disponibilitate = 1
    ORDER BY fp.program_id
")->fetchAll();

$sessions = $db->query("
    SELECT s.*, fp.nume_program
    FROM sessions s
    JOIN fitness_programs fp ON s.program_id = fp.program_id
    WHERE s.data_sesiune >= NOW()
    AND s.status = 'Disponibil'
    ORDER BY s.data_sesiune
    LIMIT 20
")->fetchAll();

include 'includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Programele noastre de <span>Fitness</span></h1>
            <p>Alege programul perfect pentru obiectivele tale de fitness și sănătate.</p>
            <div class="breadcrumb">
                <a href="<?= SITE_URL ?>/index.php">Acasă</a>
                <span>&rsaquo;</span><span>Programe</span>
            </div>
        </div>
    </div>
</div>

<!-- PROGRAME -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Programele noastre</div>
            <h2>Alege programul tău</h2>
            <p>Programe pentru toate nivelele și obiectivele fitness.</p>
        </div>
        <div class="cards-grid">
            <?php foreach ($programs as $p): ?>
            <div class="program-card" style="background:white;">
                <span class="program-badge <?= $p['tip_program']==='Grup'?'badge-grup':'badge-individual' ?>"><?= $p['tip_program'] ?></span>
                <h3><?= htmlspecialchars($p['nume_program']) ?></h3>
                <p><?= htmlspecialchars($p['descriere']) ?></p>

                <?php if ($p['trainer_name']): ?>
                <div style="display:flex;align-items:center;gap:10px;margin:16px 0;padding:12px;background:var(--gray-light);border-radius:var(--radius-sm);">
                    <?php if ($p['trainer_img']): ?>
                    <img src="<?= htmlspecialchars($p['trainer_img']) ?>" alt="<?= htmlspecialchars($p['trainer_name']) ?>"
                         style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                    <?php endif; ?>
                    <div>
                        <div style="font-weight:700;font-size:0.9rem;"><?= htmlspecialchars($p['trainer_name']) ?></div>
                        <div style="font-size:0.8rem;color:var(--primary);"><?= htmlspecialchars($p['specializare']) ?></div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="program-footer">
                    <div>
                        <span class="program-price"><?= number_format($p['pret'],2) ?> MDL</span>
                        <div style="font-size:0.75rem;color:var(--gray);margin-top:2px;">/ sesiune</div>
                    </div>
                    <span class="program-cap">👥 Max <?= $p['capacitate_maxima'] ?> pers.</span>
                </div>
                <a href="<?= SITE_URL ?>/register.php" class="btn btn-primary btn-sm" style="margin-top:14px;width:100%;justify-content:center;">Rezervă Loc</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ORAR -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">Orarul claselor</div>
            <h2>Sesiuni disponibile</h2>
            <p>Vizualizează toate sesiunile disponibile și rezervă-ți locul.</p>
        </div>
        <div style="overflow-x:auto;">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Data & Ora</th>
                        <th>Locuri disponibile</th>
                        <th>Status</th>
                        <th>Acțiune</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sessions)): ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--gray);padding:30px;">Nu există sesiuni disponibile momentan.</td></tr>
                    <?php else: ?>
                    <?php foreach ($sessions as $s): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['nume_program']) ?></strong></td>
                        <td>📅 <?= formatDateTime($s['data_sesiune']) ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="flex:1;background:#eee;border-radius:3px;height:6px;max-width:80px;">
                                    <div style="background:var(--success);height:100%;border-radius:3px;width:<?= min(100, ($s['locuri_disponibile'] / 20) * 100) ?>%"></div>
                                </div>
                                <?= $s['locuri_disponibile'] ?>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-<?= strtolower($s['status']) ?>">
                                <?= $s['status'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if (isLoggedIn() && $s['status'] === 'Disponibil'): ?>
                                <a href="<?= SITE_URL ?>/member/reservations.php?reserve=<?= $s['session_id'] ?>" class="btn btn-primary btn-sm">Rezervă</a>
                            <?php elseif ($s['status'] === 'Disponibil'): ?>
                                <a href="<?= SITE_URL ?>/login.php" class="btn btn-outline btn-sm">Login pentru rezervare</a>
                            <?php else: ?>
                                <span style="color:var(--gray);font-size:0.85rem;">Indisponibil</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <h2>Pregătit să începi?</h2>
        <p>Rezervă-ți locul acum și fă primul pas spre o viață mai sănătoasă!</p>
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= SITE_URL ?>/register.php" class="btn btn-secondary btn-lg">Înscrie-te Acum</a>
            <a href="<?= SITE_URL ?>/membre.php" class="btn btn-outline btn-lg">Vezi Abonamente</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>