<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    $f = $data['footer'] ?? [];
    foreach (['kontaktSectionTitle','qrHint','impressumLabel','datenschutzLabel'] as $k) {
        if (isset($_POST["footer__$k"])) $f[$k] = trim($_POST["footer__$k"]);
    }
    $f['staplerImage'] = $f['staplerImage'] ?? [];
    if (isset($_POST['footer__staplerImage__src'])) $f['staplerImage']['src'] = trim($_POST['footer__staplerImage__src']);
    if (isset($_POST['footer__staplerImage__alt'])) $f['staplerImage']['alt'] = trim($_POST['footer__staplerImage__alt']);

    $ws = $data['whatsappSupport'] ?? [];
    foreach (['greeting','subline','cta'] as $k) {
        if (isset($_POST["whatsappSupport__$k"])) $ws[$k] = trim($_POST["whatsappSupport__$k"]);
    }
    $data['footer'] = $f;
    $data['whatsappSupport'] = $ws;
    save_content($data);
    flash('ok', 'Footer gespeichert ✓');
    header('Location: footer.php'); exit;
}

$data = load_content();
$f = $data['footer'] ?? [];
$ws = $data['whatsappSupport'] ?? [];
$img = $f['staplerImage'] ?? [];

render_header('Footer', 'footer');
?>
<h1>Footer &amp; WhatsApp-Bubble</h1>
<p class="sub">Fußbereich der Website und die kleine WhatsApp-Blase unten rechts.</p>
<form method="post">
  <div class="card">
    <h2>Footer-Beschriftungen</h2>
    <?php render_text('footer__kontaktSectionTitle', 'Titel „Kontakt & Standort"', $f['kontaktSectionTitle'] ?? ''); ?>
    <?php render_text('footer__qrHint', 'Hinweis beim QR-Code', $f['qrHint'] ?? ''); ?>
    <div class="grid-2">
      <?php render_text('footer__impressumLabel', 'Impressum-Label', $f['impressumLabel'] ?? ''); ?>
      <?php render_text('footer__datenschutzLabel', 'Datenschutz-Label', $f['datenschutzLabel'] ?? ''); ?>
    </div>
  </div>
  <div class="card">
    <h2>Footer-Bild (Stapler)</h2>
    <?php render_media('footer__staplerImage__src', 'Bild', $img['src'] ?? '', 'image'); ?>
    <?php render_text('footer__staplerImage__alt', 'Alt-Text', $img['alt'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>WhatsApp-Bubble</h2>
    <?php render_text('whatsappSupport__greeting', 'Titel', $ws['greeting'] ?? ''); ?>
    <?php render_text('whatsappSupport__subline', 'Unterzeile', $ws['subline'] ?? ''); ?>
    <?php render_text('whatsappSupport__cta', 'Button-Text', $ws['cta'] ?? ''); ?>
  </div>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
