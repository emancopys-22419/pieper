<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    $l = $data['lager'] ?? [];
    foreach (['eyebrow','headlineDark','headlineConnector','headlineLime','supportingText','ctaLabel','modalCategory','modalFeaturesHeading','modalCta'] as $k) {
        if (isset($_POST["lager__$k"])) $l[$k] = trim($_POST["lager__$k"]);
    }
    $l['image'] = $l['image'] ?? [];
    if (isset($_POST['lager__image__src'])) $l['image']['src'] = trim($_POST['lager__image__src']);
    if (isset($_POST['lager__image__alt'])) $l['image']['alt'] = trim($_POST['lager__image__alt']);
    $data['lager'] = $l;
    save_content($data);
    flash('ok', 'Lagerlogistik gespeichert ✓');
    header('Location: lager.php'); exit;
}

$data = load_content();
$l = $data['lager'] ?? [];
$img = $l['image'] ?? [];

render_header('Lagerlogistik', 'lager');
?>
<h1>Lagerlogistik</h1>
<p class="sub">Inhalt der Lager-Sektion und zugehöriges Modal (Detail-Overlay).</p>
<form method="post">
  <div class="card">
    <h2>Headline &amp; Text</h2>
    <?php render_text('lager__eyebrow', 'Vortext', $l['eyebrow'] ?? ''); ?>
    <div class="grid-2">
      <?php render_text('lager__headlineDark', 'Headline dunkel', $l['headlineDark'] ?? ''); ?>
      <?php render_text('lager__headlineConnector', 'Headline Verbinder', $l['headlineConnector'] ?? ''); ?>
    </div>
    <?php render_text('lager__headlineLime', 'Headline grün', $l['headlineLime'] ?? ''); ?>
    <?php render_text('lager__supportingText', 'Untertext', $l['supportingText'] ?? '', '', true); ?>
    <?php render_text('lager__ctaLabel', 'Button-Text', $l['ctaLabel'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Modal (Detail-Fenster)</h2>
    <div class="grid-2">
      <?php render_text('lager__modalCategory', 'Modal-Kategorie', $l['modalCategory'] ?? ''); ?>
      <?php render_text('lager__modalCta', 'Modal-Button', $l['modalCta'] ?? ''); ?>
    </div>
    <?php render_text('lager__modalFeaturesHeading', 'Vorteile-Überschrift', $l['modalFeaturesHeading'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Bild</h2>
    <?php render_media('lager__image__src', 'Bild', $img['src'] ?? '', 'image'); ?>
    <?php render_text('lager__image__alt', 'Alt-Text', $img['alt'] ?? ''); ?>
  </div>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
