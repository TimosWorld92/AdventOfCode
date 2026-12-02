<?php

declare(strict_types=1);

/**
 * Lädt kleine PHP-Dateien aus einem Ordner ("Snips") und führt sie aus.
 * Die Ausgabe wird abgefangen, damit sie hübsch im Browser angezeigt
 * werden kann. Fehler/Warnungen werden gesammelt statt zu crashen.
 */
final class SnipRunner
{
    public function __construct(private readonly string $snipsDir)
    {
    }

    /**
     * Alle verfügbaren Snip-Namen (Dateiname ohne .php), alphabetisch.
     *
     * @return list<string>
     */
    public function all(): array
    {
        $files = glob($this->snipsDir . '/*.php') ?: [];
        $names = array_map(
            static fn (string $file): string => basename($file, '.php'),
            $files,
        );

        sort($names);

        return $names;
    }

    /** Absoluter Pfad zu einem Snip oder null, wenn es nicht existiert. */
    public function path(string $name): ?string
    {
        $safe = preg_replace('/[^A-Za-z0-9_\-]/', '', $name) ?? '';
        if ($safe === '') {
            return null;
        }

        $path = $this->snipsDir . '/' . $safe . '.php';

        return is_file($path) ? $path : null;
    }

    /**
     * Führt ein Snip aus und liefert Quelle, Ausgabe, Fehler und Laufzeit.
     *
     * @return array{name: string, source: ?string, output: string, error: ?string, warnings: list<string>, ms: float}
     */
    public function run(string $name): array
    {
        $path = $this->path($name);
        if ($path === null) {
            return [
                'name' => $name,
                'source' => null,
                'output' => '',
                'error' => "Snip \"{$name}\" wurde nicht gefunden.",
                'warnings' => [],
                'ms' => 0.0,
            ];
        }

        $warnings = [];
        set_error_handler(static function (int $severity, string $message, string $file, int $line) use (&$warnings): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            $warnings[] = sprintf('%s in %s:%d', $message, basename($file), $line);

            return true;
        });

        $start = microtime(true);
        ob_start();
        try {
            (static function () use ($path): void {
                require $path;
            })();
            $output = (string) ob_get_clean();
            $error = null;
        } catch (\Throwable $e) {
            $output = (string) ob_get_clean();
            $error = sprintf(
                '%s: %s (%s:%d)',
                $e::class,
                $e->getMessage(),
                basename($e->getFile()),
                $e->getLine(),
            );
        } finally {
            restore_error_handler();
        }

        return [
            'name' => $name,
            'source' => (string) file_get_contents($path),
            'output' => $output,
            'error' => $error,
            'warnings' => $warnings,
            'ms' => (microtime(true) - $start) * 1000,
        ];
    }
}
