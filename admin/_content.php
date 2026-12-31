<?php
// JSON-Lader und -Schreiber. content.json liegt im Docroot (Site-Root),
// also eine Ebene über /admin/.

const CONTENT_FILE = __DIR__ . '/../content.json';
const BACKUP_DIR   = __DIR__ . '/backups';

function load_content(): array {
    $raw = @file_get_contents(CONTENT_FILE);
    if ($raw === false) {
        http_response_code(500);
        die('content.json kann nicht gelesen werden: ' . CONTENT_FILE);
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        http_response_code(500);
        die('content.json ist kein gültiges JSON.');
    }
    return $data;
}

function save_content(array $data): void {
    // Backup anlegen
    if (!is_dir(BACKUP_DIR)) {
        @mkdir(BACKUP_DIR, 0755, true);
    }
    if (file_exists(CONTENT_FILE)) {
        $ts = date('Ymd-His');
        @copy(CONTENT_FILE, BACKUP_DIR . "/content-{$ts}.json");
        // Nur letzte 20 Backups behalten
        $backups = glob(BACKUP_DIR . '/content-*.json') ?: [];
        if (count($backups) > 20) {
            sort($backups);
            foreach (array_slice($backups, 0, count($backups) - 20) as $old) @unlink($old);
        }
    }

    $data['updatedAt'] = gmdate('Y-m-d\TH:i:s\Z');
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        http_response_code(500);
        die('JSON-Encoding fehlgeschlagen: ' . json_last_error_msg());
    }

    // Atomic write
    $tmp = CONTENT_FILE . '.tmp';
    file_put_contents($tmp, $json);
    rename($tmp, CONTENT_FILE);
}

function set_path(array &$data, array $path, $value): void {
    $ref = &$data;
    foreach ($path as $key) {
        if (!isset($ref[$key]) || !is_array($ref[$key])) {
            $ref[$key] = [];
        }
        $ref = &$ref[$key];
    }
    $ref = $value;
}

function get_path(array $data, array $path, $default = '') {
    foreach ($path as $key) {
        if (!is_array($data) || !array_key_exists($key, $data)) return $default;
        $data = $data[$key];
    }
    return $data;
}

/**
 * Nimmt $_POST-Felder in Form "section__key" oder "section__sub__key"
 * und merged sie zurück in das Content-Array. Dot-Nested via "__".
 */
function apply_post_to_content(array $data, array $post): array {
    foreach ($post as $k => $v) {
        if ($k === '_csrf' || $k === '_section') continue;
        $parts = explode('__', $k);
        set_path($data, $parts, is_string($v) ? trim($v) : $v);
    }
    return $data;
}
