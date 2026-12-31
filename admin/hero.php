<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

// Scenes sind ein Array — Spezial-Handling: Felder heißen "scenes__{idx}__key"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    $scenes = $data['scenes'] ?? [];
    foreach ($_POST as $k => $v) {
        if (strpos($k, 'scenes__') !== 0) continue;
        $parts = explode('__', $k);
        // parts: ["scenes", "0", "headlinePrefix"]
        $idx = (int)$parts[1];
        $field = $parts[2] ?? null;
        if ($field === null) continue;
        if (!isset($scenes[$idx])) $scenes[$idx] = [];
        $scenes[$idx][$field] = is_string($v) ? trim($v) : $v;
    }
    $data['scenes'] = $scenes;
    save_content($data);
    flash('ok', 'Hero-Sequenzen gespeichert ✓');
    header('Location: hero.php'); exit;
}

$data = load_content();
$scenes = $data['scenes'] ?? [];

render_header('Hero', 'hero');
?>
<h1>Hero-Sequenzen</h1>
<p class="sub">Vier Videos rotieren im Hero-Bereich. Pro Sequenz können Sie Video-Datei, Texte und Kategorie anpassen.</p>
<form method="post">
  <?php foreach ($scenes as $i => $s): ?>
    <div class="card scene-card">
      <h2>Sequenz <?= $i+1 ?> · <?= h($s['serviceCategory'] ?? '') ?></h2>
      <div class="grid-2">
        <?php render_text("scenes__{$i}__videoSrc", 'Video (Desktop)', $s['videoSrc'] ?? '', 'z. B. „./videos/seq1_updated.mp4"'); ?>
        <?php render_text("scenes__{$i}__mobileVideoSrc", 'Video (Mobil)', $s['mobileVideoSrc'] ?? ''); ?>
      </div>
      <?php render_text("scenes__{$i}__serviceCategory", 'Kategorie', $s['serviceCategory'] ?? '', 'Transportlogistik oder Lagerlogistik'); ?>
      <?php render_text("scenes__{$i}__overline", 'Vortext (klein)', $s['overline'] ?? ''); ?>
      <div class="grid-2">
        <?php render_text("scenes__{$i}__headlinePrefix", 'Überschrift – Teil 1', $s['headlinePrefix'] ?? '', 'z. B. „Transportlogistik,"'); ?>
        <?php render_text("scenes__{$i}__headlineSecondLinePrefix", 'Überschrift – Verbinder', $s['headlineSecondLinePrefix'] ?? '', 'z. B. „die " oder „auf die "'); ?>
      </div>
      <?php render_text("scenes__{$i}__highlightWord", 'Überschrift – Hervorhebung (grün)', $s['highlightWord'] ?? ''); ?>
      <?php render_text("scenes__{$i}__supportingText", 'Untertext', $s['supportingText'] ?? '', 'Zeilenumbruch = neue Zeile', true); ?>
    </div>
  <?php endforeach; ?>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
