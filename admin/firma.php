<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

handle_post_and_redirect('firma', ['company']);
$data = load_content();
$c = $data['company'] ?? [];

render_header('Firma', 'firma');
?>
<h1>Firma &amp; Kontaktdaten</h1>
<p class="sub">Diese Daten erscheinen im Footer, im Kontaktbereich und bei allen Direkt-Aktionen (Anrufen, Mail, WhatsApp).</p>
<form method="post">
  <div class="card">
    <h2>Firma</h2>
    <?php render_text('company__name', 'Kurzname', $c['name'] ?? '', 'z. B. „Pieper Internationale Transporte"'); ?>
    <?php render_text('company__fullName', 'Vollständiger Firmenname', $c['fullName'] ?? '', 'Rechtlich korrekter Name inkl. GmbH & Co. KG'); ?>
    <?php render_text('company__address', 'Anschrift (eine Zeile)', $c['address'] ?? '', 'z. B. „Mühlentannen 11 – 13 · 49762 Lathen"'); ?>
    <?php render_text('company__mapsHref', 'Google-Maps-Link', $c['mapsHref'] ?? '', 'Vollständige URL, wird beim Klick auf „Route planen" geöffnet'); ?>
  </div>
  <div class="card">
    <h2>Telefon &amp; E-Mail</h2>
    <div class="grid-2">
      <?php render_text('company__phoneDisplay', 'Telefon (Anzeige)', $c['phoneDisplay'] ?? ''); ?>
      <?php render_text('company__phoneHref', 'Telefon (Wählbar)', $c['phoneHref'] ?? '', 'z. B. „tel:0593393900"'); ?>
      <?php render_text('company__email', 'E-Mail', $c['email'] ?? ''); ?>
      <?php render_text('company__emailHref', 'E-Mail-Link', $c['emailHref'] ?? '', 'z. B. „mailto:info@…"'); ?>
    </div>
  </div>
  <div class="card">
    <h2>WhatsApp</h2>
    <div class="grid-2">
      <?php render_text('company__whatsappDisplay', 'WhatsApp (Anzeige)', $c['whatsappDisplay'] ?? ''); ?>
      <?php render_text('company__whatsappHref', 'WhatsApp-Link', $c['whatsappHref'] ?? '', 'z. B. „https://wa.me/495933939051"'); ?>
    </div>
  </div>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
