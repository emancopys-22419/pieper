<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    $k = $data['karriere'] ?? [];
    foreach (['eyebrow','headlinePart1','headlinePart2','headlineHighlight','exploreJobsCta','jobsHeadline','sustainabilityTitle','applyCta','copiedBadge'] as $f) {
        if (isset($_POST["karriere__$f"])) $k[$f] = trim($_POST["karriere__$f"]);
    }
    $k['image'] = $k['image'] ?? [];
    if (isset($_POST['karriere__image__src'])) $k['image']['src'] = trim($_POST['karriere__image__src']);
    if (isset($_POST['karriere__image__alt'])) $k['image']['alt'] = trim($_POST['karriere__image__alt']);
    $data['karriere'] = $k;
    save_content($data);
    flash('ok', 'Karriere gespeichert ✓');
    header('Location: karriere.php'); exit;
}

$data = load_content();
$k = $data['karriere'] ?? [];
$img = $k['image'] ?? [];

render_header('Karriere', 'karriere');
?>
<h1>Karriere</h1>
<p class="sub">Texte und Bild im Karriere-Bereich. Die Jobangebote selbst werden derzeit fest im Code gepflegt (kann auf Wunsch nachgezogen werden).</p>
<form method="post">
  <div class="card">
    <h2>Headline</h2>
    <?php render_text('karriere__eyebrow', 'Vortext', $k['eyebrow'] ?? ''); ?>
    <div class="grid-2">
      <?php render_text('karriere__headlinePart1', 'Headline – Teil 1', $k['headlinePart1'] ?? ''); ?>
      <?php render_text('karriere__headlinePart2', 'Headline – Teil 2', $k['headlinePart2'] ?? ''); ?>
    </div>
    <?php render_text('karriere__headlineHighlight', 'Headline – Hervorhebung (grün)', $k['headlineHighlight'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Buttons &amp; Labels</h2>
    <div class="grid-2">
      <?php render_text('karriere__exploreJobsCta', 'Button „Stellen entdecken"', $k['exploreJobsCta'] ?? ''); ?>
      <?php render_text('karriere__jobsHeadline', 'Überschrift Stellenliste', $k['jobsHeadline'] ?? ''); ?>
      <?php render_text('karriere__sustainabilityTitle', 'Nachhaltigkeits-Titel', $k['sustainabilityTitle'] ?? ''); ?>
      <?php render_text('karriere__applyCta', 'Button „Bewerben"', $k['applyCta'] ?? ''); ?>
    </div>
    <?php render_text('karriere__copiedBadge', 'Kopiert-Hinweis', $k['copiedBadge'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Bild</h2>
    <?php render_media('karriere__image__src', 'Bild', $img['src'] ?? '', 'image'); ?>
    <?php render_text('karriere__image__alt', 'Alt-Text', $img['alt'] ?? ''); ?>
  </div>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
