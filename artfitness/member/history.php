<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$db = getDBConnection();

// Pagination
$per_page = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $per_page;

// Filter
$filter_status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$filter_month = isset($_GET['month']) ? sanitize($_GET['month']) : '';

// Build query
$where = "WHERE r.user_id = ?";
$params = [$user_id];
$types = "i";

if ($filter_status && in_array($filter_status, ['Confirmată', 'Anulată', 'Finalizată'])) {
    $where .= " AND r.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

if ($filter_month) {
    $where .= " AND DATE_FORMAT(s.data_sesiune, '%Y-%m') = ?";
    $params[] = $filter_month;
    $types .= "s";
}

// Count total
$count_sql = "SELECT COUNT(*) as total FROM reservations r 
              LEFT JOIN sessions s ON r.session_id = s.session_id 
              $where";
$count_stmt = $db->prepare($count_sql);
$count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total_records = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $per_page);

// Fetch history
$sql = "SELECT r.reservation_id, r.status as rezervare_status, r.data_rezervare,
               s.data_sesiune, s.status as sesiune_status,
               fp.nume_program, fp.tip_program, fp.pret,
               t.nume as trainer_nume, t.specializare
        FROM reservations r
        LEFT JOIN sessions s ON r.session_id = s.session_id
        LEFT JOIN fitness_programs fp ON s.program_id = fp.program_id
        LEFT JOIN trainers t ON fp.antrenor_id = t.trainer_id
        $where
        ORDER BY s.data_sesiune DESC
        LIMIT ? OFFSET ?";

$params[] = $per_page;
$params[] = $offset;
$types .= "ii";

$stmt = $db->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Stats
$stats_sql = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN r.status='Finalizată' THEN 1 ELSE 0 END) as finalizate,
    SUM(CASE WHEN r.status='Anulată' THEN 1 ELSE 0 END) as anulate,
    SUM(CASE WHEN r.status='Confirmată' THEN 1 ELSE 0 END) as confirmate
FROM reservations r WHERE r.user_id = ?";
$stats_stmt = $db->prepare($stats_sql);
$stats_stmt->bind_param("i", $user_id);
$stats_stmt->execute();
$stats = $stats_stmt->get_result()->fetch_assoc();

// Available months for filter
$months_sql = "SELECT DISTINCT DATE_FORMAT(s.data_sesiune, '%Y-%m') as month,
               DATE_FORMAT(s.data_sesiune, '%M %Y') as month_label
               FROM reservations r
               LEFT JOIN sessions s ON r.session_id = s.session_id
               WHERE r.user_id = ?
               ORDER BY month DESC";
$months_stmt = $db->prepare($months_sql);
$months_stmt->bind_param("i", $user_id);
$months_stmt->execute();
$months = $months_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = "Istoricul Antrenamentelor";
include '../includes/header.php';
?>

<main class="member-main">
    <div class="container">
        <div class="member-layout">
            
            <!-- Sidebar -->
            <aside class="member-sidebar">
                <div class="member-avatar">
                    <div class="avatar-circle">
                        <?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <h3><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></h3>
                    <span class="member-badge">Membru</span>
                </div>
                <nav class="member-nav">
                    <a href="dashboard.php"><i>🏠</i> Dashboard</a>
                    <a href="profile.php"><i>👤</i> Profilul Meu</a>
                    <a href="reservations.php"><i>📅</i> Rezervările Mele</a>
                    <a href="history.php" class="active"><i>📊</i> Istoric Antrenamente</a>
                    <a href="subscription.php"><i>💳</i> Abonamentul Meu</a>
                    <a href="../logout.php"><i>🚪</i> Deconectare</a>
                </nav>
            </aside>

            <!-- Content -->
            <div class="member-content">
                <div class="page-header">
                    <h1>📊 Istoricul Antrenamentelor</h1>
                    <p>Vizualizează toate antrenamentele tale</p>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">🏋️</div>
                        <div class="stat-info">
                            <h3><?= $stats['total'] ?? 0 ?></h3>
                            <p>Total Sesiuni</p>
                        </div>
                    </div>
                    <div class="stat-card stat-green">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <h3><?= $stats['finalizate'] ?? 0 ?></h3>
                            <p>Finalizate</p>
                        </div>
                    </div>
                    <div class="stat-card stat-blue">
                        <div class="stat-icon">📅</div>
                        <div class="stat-info">
                            <h3><?= $stats['confirmate'] ?? 0 ?></h3>
                            <p>Confirmate</p>
                        </div>
                    </div>
                    <div class="stat-card stat-red">
                        <div class="stat-icon">❌</div>
                        <div class="stat-info">
                            <h3><?= $stats['anulate'] ?? 0 ?></h3>
                            <p>Anulate</p>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="filter-section">
                    <form method="GET" class="filter-form">
                        <div class="filter-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="">Toate</option>
                                <option value="Confirmată" <?= $filter_status === 'Confirmată' ? 'selected' : '' ?>>Confirmate</option>
                                <option value="Finalizată" <?= $filter_status === 'Finalizată' ? 'selected' : '' ?>>Finalizate</option>
                                <option value="Anulată" <?= $filter_status === 'Anulată' ? 'selected' : '' ?>>Anulate</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label>Luna</label>
                            <select name="month">
                                <option value="">Toate lunile</option>
                                <?php foreach ($months as $m): ?>
                                    <option value="<?= $m['month'] ?>" <?= $filter_month === $m['month'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['month_label']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Filtrează</button>
                        <a href="history.php" class="btn btn-secondary">Reset</a>
                    </form>
                </div>

                <!-- History Table -->
                <?php if (empty($history)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>Nu există antrenamente înregistrate</h3>
                        <p>Rezervă o sesiune pentru a începe!</p>
                        <a href="../programe.php" class="btn btn-primary">Vezi Programele</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="history-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Program</th>
                                    <th>Tip</th>
                                    <th>Antrenor</th>
                                    <th>Data Sesiunii</th>
                                    <th>Data Rezervării</th>
                                    <th>Status</th>
                                    <th>Preț</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history as $index => $item): ?>
                                    <tr>
                                        <td><?= $offset + $index + 1 ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($item['nume_program'] ?? 'N/A') ?></strong>
                                        </td>
                                        <td>
                                            <span class="type-badge type-<?= strtolower($item['tip_program'] ?? '') ?>">
                                                <?= htmlspecialchars($item['tip_program'] ?? 'N/A') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($item['trainer_nume']): ?>
                                                <div><?= htmlspecialchars($item['trainer_nume']) ?></div>
                                                <small><?= htmlspecialchars($item['specializare'] ?? '') ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item['data_sesiune']): ?>
                                                <div><?= date('d.m.Y', strtotime($item['data_sesiune'])) ?></div>
                                                <small><?= date('H:i', strtotime($item['data_sesiune'])) ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div><?= date('d.m.Y', strtotime($item['data_rezervare'])) ?></div>
                                            <small><?= date('H:i', strtotime($item['data_rezervare'])) ?></small>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?= strtolower(str_replace('ă', 'a', $item['rezervare_status'])) ?>">
                                                <?= htmlspecialchars($item['rezervare_status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= $item['pret'] ? number_format($item['pret'], 2) . ' MDL' : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>&status=<?= urlencode($filter_status) ?>&month=<?= urlencode($filter_month) ?>" class="page-btn">← Anterior</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?= $i ?>&status=<?= urlencode($filter_status) ?>&month=<?= urlencode($filter_month) ?>" 
                                   class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?= $page + 1 ?>&status=<?= urlencode($filter_status) ?>&month=<?= urlencode($filter_month) ?>" class="page-btn">Următor →</a>
                            <?php endif; ?>
                        </div>
                        <p class="pagination-info">
                            Afișând <?= $offset + 1 ?>-<?= min($offset + $per_page, $total_records) ?> din <?= $total_records ?> înregistrări
                        </p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
.member-main { padding: 40px 0; min-height: 80vh; background: #f8f9fa; }
.member-layout { display: flex; gap: 30px; align-items: flex-start; }
.member-sidebar { width: 260px; flex-shrink: 0; background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); }
.member-avatar { text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee; margin-bottom: 20px; }
.avatar-circle { width: 70px; height: 70px; background: linear-gradient(135deg, #e63946, #ff6b35); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: bold; margin: 0 auto 10px; }
.member-avatar h3 { margin: 0 0 5px; font-size: 16px; }
.member-badge { background: #e63946; color: white; padding: 2px 12px; border-radius: 20px; font-size: 12px; }
.member-nav a { display: flex; align-items: center; gap: 10px; padding: 10px 15px; border-radius: 8px; color: #555; text-decoration: none; margin-bottom: 5px; transition: all 0.2s; }
.member-nav a:hover, .member-nav a.active { background: #e63946; color: white; }
.member-content { flex: 1; }
.page-header { margin-bottom: 25px; }
.page-header h1 { font-size: 28px; color: #333; margin: 0 0 5px; }
.page-header p { color: #666; margin: 0; }
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px; }
.stat-card { background: white; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; box-shadow: 0 3px 10px rgba(0,0,0,0.07); border-left: 4px solid #e63946; }
.stat-card.stat-green { border-color: #28a745; }
.stat-card.stat-blue { border-color: #007bff; }
.stat-card.stat-red { border-color: #dc3545; }
.stat-icon { font-size: 28px; }
.stat-info h3 { margin: 0; font-size: 24px; color: #333; }
.stat-info p { margin: 0; font-size: 13px; color: #666; }
.filter-section { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 3px 10px rgba(0,0,0,0.07); }
.filter-form { display: flex; align-items: flex-end; gap: 15px; flex-wrap: wrap; }
.filter-group { display: flex; flex-direction: column; gap: 5px; }
.filter-group label { font-size: 13px; color: #666; font-weight: 600; }
.filter-group select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
.table-responsive { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 3px 10px rgba(0,0,0,0.07); overflow-x: auto; }
.history-table { width: 100%; border-collapse: collapse; }
.history-table th { background: #f8f9fa; padding: 12px 15px; text-align: left; font-size: 13px; color: #555; text-transform: uppercase; letter-spacing: 0.5px; }
.history-table td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
.history-table tr:last-child td { border-bottom: none; }
.history-table tr:hover td { background: #fafafa; }
.type-badge { padding: 3px 10px; border-radius: 20px; font-size: 12px; }
.type-individual { background: #fff3e0; color: #e65100; }
.type-grup { background: #e3f2fd; color: #1565c0; }
.status-badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.status-confirmata { background: #e3f2fd; color: #1565c0; }
.status-finalizata { background: #e8f5e9; color: #2e7d32; }
.status-anulata { background: #ffebee; color: #c62828; }
.empty-state { background: white; border-radius: 12px; padding: 60px 20px; text-align: center; box-shadow: 0 3px 10px rgba(0,0,0,0.07); }
.empty-icon { font-size: 60px; margin-bottom: 15px; }
.pagination { display: flex; gap: 8px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }
.page-btn { padding: 8px 14px; background: white; border: 1px solid #ddd; border-radius: 8px; color: #333; text-decoration: none; font-size: 14px; }
.page-btn.active { background: #e63946; color: white; border-color: #e63946; }
.pagination-info { text-align: center; color: #666; font-size: 13px; margin-top: 10px; }
.text-muted { color: #999; }
@media(max-width:900px){ .member-layout{flex-direction:column;} .member-sidebar{width:100%;} .stats-grid{grid-template-columns:repeat(2,1fr);} }
@media(max-width:500px){ .stats-grid{grid-template-columns:1fr 1fr;} }
</style>

<?php include '../includes/footer.php'; ?>