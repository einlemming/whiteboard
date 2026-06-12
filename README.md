# Whiteboard – Minimale verschlüsselte Notiz-App

## Was ist das?
Eine Google-Keep-ähnliche Notiz-App für LAMPP. Alles verschlüsselt,
kein Account, kein Server-Know-how über dein Passwort.

## Installation auf LAMPP

```bash
# a. Ins Web-Verzeichnis kopieren
cp -r whiteboard/ /var/www/html/

# 2. Schreibrechte für data/
chmod 750 /var/www/html/whiteboard/
chmod 755 /var/www/html/whiteboard/data/  # wird automatisch angelegt

# b. Fertig! Aufruf: http://localhost/whiteboard/
```

## Features
- Notizen schreiben (Titel + Freitext)
- Tags via #hashtag in Notiztext
- Bilder & Dateien anhängen (als Base64 im JSON gespeichert)
- Notizen anheften (pinnen)
- Volltextsuche
- AES-256-GCM Verschlüsselung (PBKDF2, 200k Iterationen)
- Passwort verlässt niemals den Browser
- Auto-Save (800ms nach letzter Änderung)
- Sperren-Button
- No database

## Sicherheit
- Die Verschlüsselung passiert **100% im Browser** (Web Crypto API)
- Der PHP-Server sieht nur verschlüsselten Base64-Blob
- Der `data/` Ordner ist via .htaccess von außen gesperrt
- **Kein Passwort-Reset möglich** – Passwort vergessen = Daten weg

## Optional: Passwortschutz auf Server-Ebene
Für extra Sicherheit kann zusätzlich HTTP Basic Auth über Apache aktiviert werden:

```apache
# .htaccess im whiteboard/ Ordner
AuthType Basic
AuthName "Whiteboard"
AuthUserFile /var/www/html/whiteboard/.htpasswd
Require valid-user
```

```bash
# .htpasswd erstellen
htpasswd -c /var/www/html/whiteboard/.htpasswd meinname
```

## Datei-Größen
- Bilder werden als Base64 in der JSON gespeichert
- Empfehlung: Bilder < 2MB, sonst wird die Datei groß
- Für viele/große Dateien: Komprimierung im PHP-Script ergänzen

## Struktur
```
whiteboard/
├── index.html    ← Die komplette App (HTML + JS + CSS)
├── api.php       ← PHP-Backend (~60 Zeilen)
├── data/
│   ├── .htaccess ← Sperrt direkten Zugriff
│   └── notes.enc ← Verschlüsselte Daten
└── README.md
```
