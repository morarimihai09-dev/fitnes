<?php
require_once 'includes/auth.php';
$pageTitle = 'Politica de Confidențialitate';
include 'includes/header.php';
?>
<div class="legal-content">
    <h1>Politica de Confidențialitate</h1>
    <p class="last-update">Ultima actualizare: <?= date('d.m.Y') ?> | GDPR Compliant</p>

    <h2>1. Cine suntem</h2>
    <p>Art Fitness Club SRL, cu sediul în Chișinău, Republica Moldova, str. Fitness 12, este operatorul datelor dumneavoastră cu caracter personal.</p>

    <h2>2. Ce date colectăm</h2>
    <ul>
        <li><strong>Date de identificare:</strong> nume, prenume, data nașterii, gen</li>
        <li><strong>Date de contact:</strong> adresă email, număr de telefon</li>
        <li><strong>Date de autentificare:</strong> email și parolă criptată</li>
        <li><strong>Date de utilizare:</strong> istoricul antrenamentelor, rezervările, progresul fitness</li>
        <li><strong>Date tehnice:</strong> adresa IP, tipul de browser, pagini accesate</li>
    </ul>

    <h2>3. Cum folosim datele</h2>
    <ul>
        <li>Gestionarea contului de membru și a abonamentelor</li>
        <li>Comunicări despre rezervări, programe și oferte</li>
        <li>Îmbunătățirea serviciilor noastre</li>
        <li>Respectarea obligațiilor legale</li>
        <li>Securitatea și prevenirea fraudelor</li>
    </ul>

    <h2>4. Baza legală pentru prelucrare</h2>
    <p>Prelucrăm datele pe baza: consimțământului dumneavoastră, executării contractului de abonament, interesului legitim și obligațiilor legale.</p>

    <h2>5. Securitatea datelor</h2>
    <p>Implementăm măsuri tehnice și organizatorice adecvate: criptarea parolelor (bcrypt), conexiuni HTTPS, protecție împotriva SQL injection și accesul restricționat la date.</p>

    <h2>6. Drepturile dumneavoastră (GDPR)</h2>
    <ul>
        <li>Dreptul de acces la datele personale</li>
        <li>Dreptul la rectificare</li>
        <li>Dreptul la ștergere ("dreptul de a fi uitat")</li>
        <li>Dreptul la portabilitatea datelor</li>
        <li>Dreptul de opoziție</li>
        <li>Dreptul la restricționarea prelucrării</li>
    </ul>

    <h2>7. Cookies</h2>
    <p>Utilizăm cookie-uri esențiale pentru funcționarea site-ului și cookie-uri analitice (Google Analytics) pentru îmbunătățirea experienței. Puteți dezactiva cookie-urile din setările browserului.</p>

    <h2>8. Păstrarea datelor</h2>
    <p>Datele sunt păstrate pe durata relației contractuale și maxim 5 ani după încetarea abonamentului, cu excepția datelor pentru care legea prevede termene diferite.</p>

    <h2>9. Contact DPO</h2>
    <p>Pentru exercitarea drepturilor sau orice întrebare privind confidențialitatea: <a href="mailto:privacy@artfitness.md">privacy@artfitness.md</a></p>
</div>
<?php include 'includes/footer.php'; ?>