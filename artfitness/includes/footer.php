<?php
$currentYear = date('Y');
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-logo">
                    <span>💪</span>
                    <div>
                        <strong>ART FITNESS CLUB</strong>
                        <small>Republica Moldova</small>
                    </div>
                </div>
                <p>Clubul de fitness premium din Chișinău, dedicat sănătății și performanței tale.</p>
                <div class="social-links">
                    <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 001.46 6.42 29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/><polygon fill="white" points="9.75,15.02 15.5,12 9.75,8.98 9.75,15.02"/></svg>
                    </a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Navigare</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">Acasă</a></li>
                    <li><a href="<?= SITE_URL ?>/despre.php">Despre noi</a></li>
                    <li><a href="<?= SITE_URL ?>/servicii.php">Servicii</a></li>
                    <li><a href="<?= SITE_URL ?>/programe.php">Programe</a></li>
                    <li><a href="<?= SITE_URL ?>/membre.php">Membre</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Cont</h4>
                <ul>
                    <li><a href="<?= SITE_URL ?>/register.php">Înregistrare</a></li>
                    <li><a href="<?= SITE_URL ?>/login.php">Autentificare</a></li>
                    <li><a href="<?= SITE_URL ?>/member/dashboard.php">Dashboard</a></li>
                    <li><a href="<?= SITE_URL ?>/member/subscription.php">Abonament</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul class="contact-list">
                    <li>📍 Str. Fitness 12, Chișinău, Moldova</li>
                    <li>📞 <a href="tel:+37322123456">+373 22 123 456</a></li>
                    <li>📧 <a href="mailto:contact@artfitness.md">contact@artfitness.md</a></li>
                    <li>🕐 Lun-Vin: 06:00–22:00</li>
                    <li>🕐 Sâm-Dum: 08:00–20:00</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= $currentYear ?> Art Fitness Club. Toate drepturile rezervate.</p>
            <div class="footer-links">
                <a href="<?= SITE_URL ?>/termeni.php">Termeni și condiții</a>
                <a href="<?= SITE_URL ?>/confidentialitate.php">Politica de confidențialitate</a>
            </div>
        </div>
    </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>