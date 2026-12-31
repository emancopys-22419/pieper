<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    // Nur „about"-Branch anfassen
    $about = $data['about'] ?? [];
    // Flache Felder
    foreach (['eyebrow','headlinePart1','headlinePart2','headlineHighlight','paragraph','ctaLabel','ctaAriaLabel'] as $k) {
        if (isset($_POST["about__$k"])) $about[$k] = trim($_POST["about__$k"]);
    }
    // Bilder
    $about['images'] = $about['images'] ?? [];
    foreach (['truck','warehouse'] as $imgKey) {
        $about['images'][$imgKey] = $about['images'][$imgKey] ?? [];
        if (isset($_POST["about__images__{$imgKey}__src"]))
            $about['images'][$imgKey]['src'] = trim($_POST["about__images__{$imgKey}__src"]);
        if (isset($_POST["about__images__{$imgKey}__alt"]))
            $about['images'][$imgKey]['alt'] = trim($_POST["about__images__{$imgKey}__alt"]);
    }
    // Values (3 Spalten)
    $about['values'] = $about['values'] ?? [];
    for ($i=0; $i<3; $i++) {
        $about['values'][$i] = $about['values'][$i] ?? [];
        foreach (['icon','title','desc'] as $k) {
            if (isset($_POST["about__values__{$i}__{$k}"]))
                $about['values'][$i][$k] = trim($_POST["about__values__{$i}__{$k}"]);
        }
    }
    // Stats (2 Items)
    $about['stats'] = $about['stats'] ?? [];
    for ($i=0; $i<2; $i++) {
        $about['stats'][$i] = $about['stats'][$i] ?? [];
        foreach (['title','subtitle'] as $k) {
            if (isset($_POST["about__stats__{$i}__{$k}"]))
                $about['stats'][$i][$k] = trim($_POST["about__stats__{$i}__{$k}"]);
        }
    }
    $data['about'] = $about;
    save_content($data);
    flash('ok', '„Über uns" gespeichert ✓');
    header('Location: ueber.php'); exit;
}

$data = load_content();
$a = $data['about'] ?? [];
$values = $a['values'] ?? [];
$stats = $a['stats'] ?? [];

render_header('Über uns', 'ueber');
?>
<h1>Über uns</h1>
<p class="sub">Firmen-Vorstellung mit Headline, Fließtext und drei Werte-Kacheln.</p>
<form method="post">
  <div class="card">
    <h2>Headline &amp; Text</h2>
    <?php render_text('about__eyebrow', 'Vortext', $a['eyebrow'] ?? ''); ?>
    <div class="grid-2">
      <?php render_text('about__headlinePart1', 'Headline – Teil 1', $a['headlinePart1'] ?? ''); ?>
      <?php render_text('about__headlinePart2', 'Headline – Teil 2', $a['headlinePart2'] ?? ''); ?>
    </div>
    <?php render_text('about__headlineHighlight', 'Headline – Hervorhebung (grün)', $a['headlineHighlight'] ?? ''); ?>
    <?php render_text('about__paragraph', 'Fließtext', $a['paragraph'] ?? '', '', true); ?>
    <div class="grid-2">
      <?php render_text('about__ctaLabel', 'Button-Text', $a['ctaLabel'] ?? ''); ?>
      <?php render_text('about__ctaAriaLabel', 'Button-Beschriftung (Barrierefreiheit)', $a['ctaAriaLabel'] ?? ''); ?>
    </div>
  </div>

  <div class="card">
    <h2>Werte-Kacheln</h2>
    <?php for ($i=0; $i<3; $i++):
      $v = $values[$i] ?? []; ?>
    <div class="grid-2" style="padding: 12px 0; border-top: <?= $i>0 ? '1px solid var(--border)' : 'none' ?>;">
      <?php render_text("about__values__{$i}__title", 'Titel', $v['title'] ?? ''); ?>
      <?php render_text("about__values__{$i}__icon", 'Icon (lucide-react Name)', $v['icon'] ?? '', 'z. B. ShieldCheck, Users, TrendingUp'); ?>
    </div>
    <?php render_text("about__values__{$i}__desc", 'Beschreibung', $v['desc'] ?? ''); ?>
    <?php endfor; ?>
  </div>

  <div class="card">
    <h2>Bilder</h2>
    <?php foreach (['truck' => 'LKW-Bild', 'warehouse' => 'Lager-Bild'] as $k => $label):
      $img = $a['images'][$k] ?? []; ?>
    <h3 style="margin-top:0; font-size:15px;"><?= h($label) ?></h3>
    <?php render_text("about__images__{$k}__src", 'Bild-Pfad', $img['src'] ?? '', 'z. B. „./images/truck_highway_main.webp"'); ?>
    <?php render_text("about__images__{$k}__alt", 'Alt-Text', $img['alt'] ?? '', 'Wird von Screenreadern vorgelesen'); ?>
    <hr style="border:0; border-top:1px solid var(--border); margin: 16px 0;">
    <?php endforeach; ?>
  </div>

  <div class="card">
    <h2>Stats-Band (unten)</h2>
    <?php for ($i=0; $i<2; $i++):
      $s = $stats[$i] ?? []; ?>
      <div class="grid-2" style="padding: 12px 0; border-top: <?= $i>0 ? '1px solid var(--border)' : 'none' ?>;">
        <?php render_text("about__stats__{$i}__title", 'Titel', $s['title'] ?? ''); ?>
        <?php render_text("about__stats__{$i}__subtitle", 'Untertitel', $s['subtitle'] ?? ''); ?>
      </div>
    <?php endfor; ?>
  </div>

  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
