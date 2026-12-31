<?php
// Shared layout helpers.
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function render_header(string $title, string $active = ''): void {
    $pages = [
        'index'     => ['label' => 'Übersicht',    'file' => 'index.php'],
        'firma'     => ['label' => 'Firma & Kontaktdaten', 'file' => 'firma.php'],
        'hero'      => ['label' => 'Hero (Videos & Texte)', 'file' => 'hero.php'],
        'ueber'     => ['label' => 'Über uns',     'file' => 'ueber.php'],
        'transport' => ['label' => 'Transportlogistik', 'file' => 'transport.php'],
        'lager'     => ['label' => 'Lagerlogistik', 'file' => 'lager.php'],
        'karriere'  => ['label' => 'Karriere',     'file' => 'karriere.php'],
        'kontakt'   => ['label' => 'Kontakt',      'file' => 'kontakt.php'],
        'footer'    => ['label' => 'Footer',       'file' => 'footer.php'],
    ];
    ?>
<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($title) ?> · Pieper Admin</title>
<link rel="icon" href="../favicon.ico">
<style>
  :root {
    --bg: #0e1613;
    --card: #ffffff;
    --ink: #1a2420;
    --muted: #6b7a74;
    --lime: #85C441;
    --lime-dark: #6ba532;
    --border: #e5e9e7;
    --radius: 10px;
  }
  * { box-sizing: border-box; }
  html,body { margin:0; padding:0; background: #f3f5f3; color: var(--ink); font-family: -apple-system, BlinkMacSystemFont, "Inter", "Segoe UI", sans-serif; }
  header.top { background: var(--bg); color:#fff; padding: 12px 20px; display:flex; align-items:center; justify-content:space-between; }
  header.top .brand { font-weight: 800; letter-spacing: 0.08em; }
  header.top .brand span { color: var(--lime); }
  header.top a.logout { color:#fff; text-decoration:none; opacity: 0.75; font-size: 14px; }
  header.top a.logout:hover { opacity: 1; }
  nav.tabs { background:#fff; border-bottom:1px solid var(--border); padding: 0 20px; display:flex; flex-wrap:wrap; gap: 2px; overflow-x:auto; }
  nav.tabs a { padding: 14px 16px; text-decoration:none; color: var(--muted); font-weight:600; font-size: 14px; border-bottom: 3px solid transparent; white-space:nowrap; }
  nav.tabs a.active { color: var(--ink); border-bottom-color: var(--lime); }
  nav.tabs a:hover { color: var(--ink); }
  main { padding: 28px 20px 80px; max-width: 980px; margin: 0 auto; }
  h1 { margin: 0 0 8px; font-size: 28px; }
  .sub { color: var(--muted); margin-bottom: 24px; font-size: 14px; }
  .card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px; margin-bottom: 18px; }
  .card h2 { margin: 0 0 14px; font-size: 18px; }
  .row { margin-bottom: 14px; }
  .row label { display:block; font-size: 13px; font-weight:600; color: var(--muted); margin-bottom: 6px; }
  .row input[type=text], .row input[type=email], .row input[type=url], .row textarea {
    width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit; font-size: 14px; background:#fafbfa;
  }
  .row textarea { min-height: 90px; resize: vertical; line-height: 1.45; }
  .row input:focus, .row textarea:focus { outline: 2px solid var(--lime); outline-offset: 0; border-color: transparent; }
  .row .hint { font-size: 12px; color: var(--muted); margin-top: 4px; }
  .grid-2 { display:grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  @media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } }
  .btn-row { display:flex; gap: 10px; align-items:center; margin-top: 24px; position: sticky; bottom: 20px; }
  button, .btn { background: var(--lime); color: #0e1613; border: 0; padding: 12px 22px; border-radius: 8px; font-weight: 700; cursor:pointer; font-size: 15px; box-shadow: 0 2px 8px rgba(0,0,0,.08); text-decoration:none; display:inline-block; }
  button:hover, .btn:hover { background: var(--lime-dark); color:#fff; }
  .btn.secondary { background:#fff; color: var(--ink); border: 1px solid var(--border); box-shadow:none; }
  .flash { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight:600; }
  .flash.ok { background: #e6f4d9; color: #3b6b1b; border: 1px solid #c5e0a5; }
  .flash.err { background: #fde8e8; color: #9b2c2c; border: 1px solid #f4b4b4; }
  .scene-card { border-left: 4px solid var(--lime); }
  .inline { display:flex; gap: 8px; align-items:center; }
</style>
</head>
<body>
<header class="top">
  <div class="brand">PIEPER<span>·</span>Admin</div>
  <div>
    <a href="../?preview=1" target="_blank" class="logout" style="margin-right:16px">Vorschau öffnen ↗</a>
    <a href="logout.php" class="logout">Abmelden</a>
  </div>
</header>
<nav class="tabs">
  <?php foreach ($pages as $slug => $p): ?>
    <a href="<?= h($p['file']) ?>" class="<?= $active === $slug ? 'active' : '' ?>"><?= h($p['label']) ?></a>
  <?php endforeach; ?>
</nav>
<main>
<?php
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash ' . h($f['kind']) . '">' . h($f['msg']) . '</div>';
    }
}

function render_footer(): void {
    ?>
</main>
</body>
</html>
    <?php
}

function render_text(string $name, string $label, $value, string $hint = '', bool $textarea = false): void {
    echo '<div class="row"><label for="' . h($name) . '">' . h($label) . '</label>';
    if ($textarea) {
        echo '<textarea name="' . h($name) . '" id="' . h($name) . '">' . h($value) . '</textarea>';
    } else {
        echo '<input type="text" name="' . h($name) . '" id="' . h($name) . '" value="' . h($value) . '">';
    }
    if ($hint) echo '<div class="hint">' . h($hint) . '</div>';
    echo '</div>';
}

function flash(string $kind, string $msg): void {
    $_SESSION['flash'] = ['kind' => $kind, 'msg' => $msg];
}

function handle_post_and_redirect(string $section, array $allowed_keys = []): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $data = load_content();
    // Filter POST auf erlaubte Keys (section__…)
    $post = [];
    foreach ($_POST as $k => $v) {
        if ($k === '_csrf' || $k === '_section') continue;
        // Nur Keys die mit dem Section-Prefix starten
        if ($allowed_keys === [] || in_array(explode('__', $k)[0], $allowed_keys, true)) {
            $post[$k] = $v;
        }
    }
    $new = apply_post_to_content($data, $post);
    save_content($new);
    flash('ok', 'Gespeichert ✓');
    header('Location: ' . basename($_SERVER['PHP_SELF']));
    exit;
}
