<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

$data = load_content();
$updatedAt = $data['updatedAt'] ?? '–';

render_header('Übersicht', 'index');
?>
<h1>Willkommen zurück.</h1>
<p class="sub">Verwalten Sie alle Texte und Bilder Ihrer Website. Zuletzt aktualisiert: <strong><?= h($updatedAt) ?></strong></p>

<div class="card">
  <h2>Was möchten Sie bearbeiten?</h2>
  <div class="grid-2">
    <a class="btn secondary" href="firma.php">Firma &amp; Kontaktdaten →</a>
    <a class="btn secondary" href="hero.php">Hero (Videos &amp; Texte) →</a>
    <a class="btn secondary" href="ueber.php">Über uns →</a>
    <a class="btn secondary" href="transport.php">Transportlogistik →</a>
    <a class="btn secondary" href="lager.php">Lagerlogistik →</a>
    <a class="btn secondary" href="karriere.php">Karriere →</a>
    <a class="btn secondary" href="kontakt.php">Kontakt →</a>
    <a class="btn secondary" href="footer.php">Footer →</a>
  </div>
</div>

<div class="card">
  <h2>Hinweise zur Bedienung</h2>
  <ul style="margin:0; padding-left: 20px; line-height: 1.7; color: #4a544f; font-size: 14px;">
    <li>Änderungen werden sofort auf der Website wirksam (nach einem Seiten-Reload).</li>
    <li>Von jeder Speicherung wird automatisch ein Backup angelegt (max. 20 Versionen).</li>
    <li>Bilder &amp; Videos werden per FTP auf den Server geladen und hier nur per Pfad angegeben, z.B. <code>./images/mein-bild.webp</code>.</li>
    <li>In allen längeren Texten erzeugt <strong>eine neue Zeile</strong> einen Zeilenumbruch auf der Website.</li>
  </ul>
</div>

<?php render_footer(); ?>
