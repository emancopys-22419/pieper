<?php
// Datei-Upload-Logik für Bilder und Videos. Zielordner liegen eine Ebene über /admin/.

function handle_media_upload(string $type): array {
    if ($type === 'image') {
        $allowed_ext  = ['jpg','jpeg','png','webp','svg','gif'];
        $allowed_mime = ['image/jpeg','image/png','image/webp','image/svg+xml','image/gif'];
        $target_dir   = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR . 'images';
        $url_prefix   = './images/';
        $max_size     = 15 * 1024 * 1024; // 15 MB
    } elseif ($type === 'video') {
        $allowed_ext  = ['mp4','webm','mov','m4v'];
        $allowed_mime = ['video/mp4','video/webm','video/quicktime','video/x-m4v','application/octet-stream']; // IONOS liefert mp4 teilweise als octet-stream
        $target_dir   = realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR . 'videos';
        $url_prefix   = './videos/';
        $max_size     = 150 * 1024 * 1024; // 150 MB
    } else {
        return ['ok' => false, 'error' => 'Unbekannter Upload-Typ.'];
    }

    if (!isset($_FILES['file']) || !is_array($_FILES['file'])) {
        return ['ok' => false, 'error' => 'Keine Datei empfangen.'];
    }
    $file = $_FILES['file'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $codes = [
            UPLOAD_ERR_INI_SIZE   => 'Datei größer als vom Server erlaubt (php.ini).',
            UPLOAD_ERR_FORM_SIZE  => 'Datei größer als vom Formular erlaubt.',
            UPLOAD_ERR_PARTIAL    => 'Datei wurde nur teilweise übertragen.',
            UPLOAD_ERR_NO_FILE    => 'Keine Datei ausgewählt.',
            UPLOAD_ERR_NO_TMP_DIR => 'Temp-Verzeichnis fehlt.',
            UPLOAD_ERR_CANT_WRITE => 'Schreiben fehlgeschlagen.',
            UPLOAD_ERR_EXTENSION  => 'PHP-Extension blockiert den Upload.',
        ];
        return ['ok' => false, 'error' => $codes[$file['error']] ?? ('Upload-Fehler ' . $file['error'])];
    }
    if ($file['size'] > $max_size) {
        return ['ok' => false, 'error' => 'Datei zu groß (max. ' . (int)($max_size/1024/1024) . ' MB).'];
    }

    $orig = $file['name'];
    $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext, true)) {
        return ['ok' => false, 'error' => 'Dateityp „' . htmlspecialchars($ext) . '" ist nicht erlaubt.'];
    }

    // MIME-Check (best effort)
    $mime = '';
    if (function_exists('finfo_open')) {
        $f = finfo_open(FILEINFO_MIME_TYPE);
        $mime = (string)finfo_file($f, $file['tmp_name']);
        finfo_close($f);
    }
    // SVG wird vom finfo oft als text/xml zurück gegeben
    if ($ext === 'svg' && in_array($mime, ['text/xml','application/xml','text/plain'], true)) {
        $mime = 'image/svg+xml';
    }
    if ($mime !== '' && !in_array($mime, $allowed_mime, true)) {
        return ['ok' => false, 'error' => 'MIME-Typ „' . htmlspecialchars($mime) . '" ist nicht erlaubt.'];
    }

    // Safe filename
    $base = pathinfo($orig, PATHINFO_FILENAME);
    $base = preg_replace('/[^a-zA-Z0-9_-]/', '_', $base);
    $base = trim($base, '_');
    if ($base === '') $base = 'datei';
    if (!is_dir($target_dir)) @mkdir($target_dir, 0755, true);

    $filename = $base . '.' . $ext;
    $target   = $target_dir . DIRECTORY_SEPARATOR . $filename;
    $i = 1;
    while (file_exists($target)) {
        $filename = $base . '_' . $i . '.' . $ext;
        $target   = $target_dir . DIRECTORY_SEPARATOR . $filename;
        $i++;
    }

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['ok' => false, 'error' => 'Datei konnte nicht gespeichert werden.'];
    }
    @chmod($target, 0644);

    return [
        'ok'       => true,
        'path'     => $url_prefix . $filename,
        'filename' => $filename,
        'size'     => $file['size'],
        'mime'     => $mime,
    ];
}
