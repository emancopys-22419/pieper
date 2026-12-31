<?php
require __DIR__ . '/_auth.php';
require_login();
require __DIR__ . '/_content.php';
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = load_content();
    $k = $data['kontakt'] ?? [];
    foreach (['directKontaktLabel','eyebrow','headlineDark','headlineLime','phoneLabel','emailLabel','whatsappLabel','mapConsentTitle','mapInfoTitle','routeLabel'] as $f) {
        if (isset($_POST["kontakt__$f"])) $k[$f] = trim($_POST["kontakt__$f"]);
    }
    $data['kontakt'] = $k;
    save_content($data);
    flash('ok', 'Kontakt gespeichert ✓');
    header('Location: kontakt.php'); exit;
}

$data = load_content();
$k = $data['kontakt'] ?? [];

render_header('Kontakt', 'kontakt');
?>
<h1>Kontakt-Sektion</h1>
<p class="sub">Alle Texte rund um Anrufen, Mail, WhatsApp und Google-Maps-Karte. Die eigentlichen Kontaktdaten pflegen Sie unter <a href="firma.php">Firma</a>.</p>
<form method="post">
  <div class="card">
    <h2>Überschrift</h2>
    <?php render_text('kontakt__eyebrow', 'Vortext', $k['eyebrow'] ?? ''); ?>
    <div class="grid-2">
      <?php render_text('kontakt__headlineDark', 'Headline dunkel', $k['headlineDark'] ?? ''); ?>
      <?php render_text('kontakt__headlineLime', 'Headline grün', $k['headlineLime'] ?? ''); ?>
    </div>
    <?php render_text('kontakt__directKontaktLabel', 'Label „Direkter Kontakt"', $k['directKontaktLabel'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Direkt-Buttons</h2>
    <?php render_text('kontakt__phoneLabel', 'Beschriftung Anruf', $k['phoneLabel'] ?? ''); ?>
    <?php render_text('kontakt__emailLabel', 'Beschriftung Mail', $k['emailLabel'] ?? ''); ?>
    <?php render_text('kontakt__whatsappLabel', 'Beschriftung WhatsApp', $k['whatsappLabel'] ?? ''); ?>
  </div>
  <div class="card">
    <h2>Google-Maps-Karte</h2>
    <?php render_text('kontakt__mapConsentTitle', 'Consent-Titel', $k['mapConsentTitle'] ?? '', 'Text bevor die Karte geladen wird'); ?>
    <?php render_text('kontakt__mapInfoTitle', 'Info-Fenster-Titel', $k['mapInfoTitle'] ?? ''); ?>
    <?php render_text('kontakt__routeLabel', 'Button „Route planen"', $k['routeLabel'] ?? ''); ?>
  </div>
  <div class="btn-row">
    <button type="submit">Änderungen speichern</button>
    <a class="btn secondary" href="index.php">Abbrechen</a>
  </div>
</form>
<?php render_footer(); ?>
