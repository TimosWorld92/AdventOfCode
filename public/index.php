<?php

declare(strict_types=1);

require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/SnipRunner.php';

$runner = new SnipRunner(dirname(__DIR__) . '/snips');
$snips = $runner->all();

$current = $_GET['snip'] ?? null;
$current = is_string($current) && $current !== '' ? $current : null;

$result = $current !== null ? $runner->run($current) : null;
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $current !== null ? e($current) . ' · ' : '' ?>PHP Playground</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">🐘 PHP&nbsp;Playground</a>
    <span class="hint">Datei in <code>snips/</code> bearbeiten &amp; neu laden</span>
</header>

<div class="layout">
    <aside class="sidebar">
        <h2>Snips</h2>
        <nav>
            <?php if ($snips === []): ?>
                <p class="muted">Noch keine Snips vorhanden.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($snips as $snip): ?>
                        <li>
                            <a href="?snip=<?= rawurlencode($snip) ?>"
                               class="<?= $snip === $current ? 'active' : '' ?>">
                                <?= e($snip) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </nav>
    </aside>

    <main class="content">
        <?php if ($result === null): ?>
            <h1>Willkommen 👋</h1>
            <p>
                Wähle links einen Snip aus oder lege eine neue <code>.php</code>-Datei
                im Ordner <code>snips/</code> an. Danach einfach die Seite neu laden.
            </p>
            <p>Im Browser läuft ein PHP-Entwicklungsserver. Beispiel für <code>snips/scratch.php</code>:</p>
            <pre class="dump">&lt;?php

$zahlen = [3, 1, 4, 1, 5, 9, 2, 6];
sort($zahlen);
dump($zahlen, array_sum($zahlen));

echo '&lt;p&gt;Fertig!&lt;/p&gt;';</pre>
            <p class="muted">Tipp: <code>dump()</code>, <code>dd()</code> und <code>e()</code> stehen in jedem Snip bereit.</p>
        <?php else: ?>
            <div class="result-head">
                <h1><?= e($result['name']) ?></h1>
                <span class="badge"><?= number_format($result['ms'], 2, ',', '.') ?> ms</span>
            </div>

            <?php if ($result['error'] !== null): ?>
                <div class="notice error">💥 <?= e($result['error']) ?></div>
            <?php endif; ?>

            <?php foreach ($result['warnings'] as $warning): ?>
                <div class="notice warn">⚠️ <?= e($warning) ?></div>
            <?php endforeach; ?>

            <h2>Ausgabe</h2>
            <div class="output">
                <?php if (trim($result['output']) === '' && $result['error'] === null): ?>
                    <p class="muted">(keine Ausgabe)</p>
                <?php else: ?>
                    <?= $result['output'] ?>
                <?php endif; ?>
            </div>

            <details class="source" <?= $result['error'] !== null ? 'open' : '' ?>>
                <summary>Quellcode</summary>
                <?php if ($result['source'] !== null): ?>
                    <?php highlight_string($result['source']); ?>
                <?php endif; ?>
            </details>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
