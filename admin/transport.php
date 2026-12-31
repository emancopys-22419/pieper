<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    $t = $data['transport'] ?? [];
    foreach (['eyebrow','headlineDark','headlineConnector','headlineLime','supportingText','ctaLabel','modalCategory','modalFeaturesHeading','modalCta'] as $k) {
        if (isset($_POST["transport__$k"])) $t[$k] = trim($_POST["transport__$k"]);
    }
    // Brand values (Kommagetrennt)
    if (isset($_POST['transport__brandValues'])) {
        $t['brandValues'] = array_values(array_filter(array_map('trim', explode(',', $_POST['transport__brandValues']))));
    }
    $t['image'] = $t['image'] ?? [];
    if (isset($_POST['transport__image__src'])) $t['image']['src'] = trim($_POST['transport__image__src']);
    if (isset($_POST['transport__image__alt'])) $t['image']['alt'] = trim($_POST['transport__image__alt']);
    $data['transport'] = $t;
    save_content($data);
    flash('ok', 'Transportlogistik gespeichert ✓');
    header('Location: transport.php'); exit;
}

$data = load_content();
$t = $data['transport'] ?? [];
$img = $t['image'] ?? [];

render_header('Transportlogistik', 'transport');
?>
<h1>Transportlogistik</h1>
<p class="sub">Inhalt der Transport-Sektion und zugehöriges Modal (Detail-Overlay).</p>
<form method="post">
  <div class="card">
    <h2>Headline &amp; Text</h2>
    <?php render_text('transport__eyebrow', 'Vortext', $t['eyebrow'] ?? ''); ?>
    <div class="grid-2">
      <?php render_text('transport__headlineDark', 'Headline dunkel', $t['headlineDark'] ?? ''); ?>
      <?php render_text('transport__headlineConnector', 'Headline Verbinder', $t['headlineConnector'] ?? ''); ?>
    </div>
    <?php render_text('transport__headlineLime', 'Headline grün', $t['headlineLime'] ?? ''); ?>
    <?php render_text('transport__supportingText', 'Untertext', $t['supportingText'] ?? '', '', true); ?>
    <?php render_text('transport__ctaLabel', 'Button-Text', $t['ctaLabel'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Brand-Werte (Ticker-Band)</h2>
    <?php render_text('transport__brandValues', 'Werte, komma-getrennt', implode(', ', $t['brandValues'] ?? []), 'z. B. „DEUTSCHLAND, EUROPA, ZUVERLÄSSIG"'); ?>
  </div>
  <div class="card">
    <h2>Modal (Detail-Fenster)</h2>
    <div class="grid-2">
      <?php render_text('transport__modalCategory', 'Modal-Kategorie', $t['modalCategory'] ?? ''); ?>
      <?php render_text('transport__modalCta', 'Modal-Button', $t['modalCta'] ?? ''); ?>
    </div>
    <?php render_text('transport__modalFeaturesHeading', 'Vorteile-Überschrift', $t['modalFeaturesHeading'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Bild</h2>
    <?php render_media('transport__image__src', 'Bild', $img['src'] ?? '', 'image'); ?>
    <?php render_text('transport__image__alt', 'Alt-Text', $img['alt'] ?? ''); ?>
  </div>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
