# Pieper Content-Dashboard

Kleines PHP-Admin, das `/content.json` neben der Site pflegt. Die Site lädt `content.json`
zur Laufzeit (siehe `src/context/ContentContext.jsx`), Änderungen sind also sofort nach
Reload sichtbar.

## Login

- Benutzer: `pieper`
- Passwort: `Pieper2026Admin!`

(Beides in `_auth.php` oben anpassen, bevor live.)

## Lokal testen

Du brauchst PHP (≥7.4). Dann aus dem Repo-Root:

```bash
# 1) Site bauen, damit dist/content.json + index.html vorliegen
npm run build

# 2) In dist/ den Admin-Ordner reinkopieren und einen PHP-Server starten
cp -r admin dist/admin
cd dist
php -S localhost:8080
```

Dann im Browser:

- Site: <http://localhost:8080/>
- Admin: <http://localhost:8080/admin/>

Save im Admin → Site reloaden → neue Texte sind da.

## Produktion

`admin/` liegt auf dem Server unter `/<docroot>/admin/`.
`content.json` liegt direkt im Docroot (neben `index.html`).

## Aufbau

- `index.php` — Übersicht, Links zu den Section-Seiten
- `firma.php` — Kontaktdaten, Adresse, Telefon, Mail, WhatsApp
- `hero.php` — vier Hero-Sequenzen (Video, Texte, Highlight)
- `ueber.php` — Über uns inkl. Werte-Kacheln, Bilder, Stats
- `transport.php` — Transportlogistik-Sektion & Modal
- `lager.php` — Lagerlogistik-Sektion & Modal
- `karriere.php` — Karriere-Headlines & Bild
- `kontakt.php` — Kontakt-Labels & Maps-Consent-Text
- `footer.php` — Footer + WhatsApp-Bubble

- `_auth.php` — Session & Login-Gate (interne Datei, in `.htaccess` gesperrt)
- `_content.php` — Load/Save von `content.json` inkl. Backup-Rotation (20 Versionen in `admin/backups/`)
- `_layout.php` — gemeinsames Layout + Form-Helfer

## Hinweise

- Jeder Save erzeugt automatisch ein Backup in `admin/backups/content-YYYYMMDD-HHMMSS.json`.
- Nur die letzten 20 Backups werden behalten.
- `backups/` ist per `.htaccess` nicht öffentlich erreichbar.
- Bilder/Videos selber kommen per FTP auf den Server, im Admin wird nur der Pfad gepflegt
  (z. B. `./images/mein-bild.webp`).
