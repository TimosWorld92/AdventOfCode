# PHP Playground

Kleines PHP-Projekt zum Ausprobieren: Du legst eine `.php`-Datei in `snips/` ab
und siehst die Ausgabe direkt im Browser.

## Starten

```bash
docker compose up -d
```

Dann im Browser öffnen: **http://localhost:8080**

Stoppen:

```bash
docker compose down
```

## Benutzen

- Neue Snips sind einfach Dateien in `snips/`, z. B. `snips/mein-test.php`.
- Datei bearbeiten und im Browser neu laden (F5) — fertig.
- `snips/scratch.php` ist die Spielwiese für schnelle Experimente.

In jedem Snip stehen automatisch drei Helfer bereit:

| Helfer        | Zweck                                                        |
| ------------- | ------------------------------------------------------------ |
| `dump($x)`    | Wert lesbar ausgeben (auch Arrays/Objekte), mehrfach möglich |
| `dd($x)`      | wie `dump()`, bricht danach ab                               |
| `e($x)`       | Text HTML-sicher ausgeben                                    |

Beispiel `snips/mein-test.php`:

```php
<?php

$zahlen = [3, 1, 4, 1, 5];
sort($zahlen);

dump($zahlen, array_sum($zahlen));

echo '<p>Summe: ' . e(array_sum($zahlen)) . '</p>';
```

Fehler und Warnungen (z. B. undefinierte Variablen) werden oben auf der
Snip-Seite angezeigt statt die Seite abzubrechen. Siehe `snips/fehler-demo.php`.

## Aufbau

```
.
├── docker-compose.yml     # PHP-Entwicklungsserver (php:8.3-cli)
├── public/
│   ├── index.php          # Oberfläche / Routing
│   └── assets/style.css
├── snips/                 # hier kommen deine Skripte rein
│   ├── scratch.php
│   ├── fizzbuzz.php
│   └── fehler-demo.php
└── src/
    ├── SnipRunner.php     # führt Snips aus, fängt Ausgabe/Fehler ab
    └── helpers.php        # dump(), dd(), e()
```

## Anderen Port verwenden

In `docker-compose.yml` die Zeile `- "8080:8080"` anpassen, z. B. `- "8090:8080"`,
und danach `docker compose up -d`.
