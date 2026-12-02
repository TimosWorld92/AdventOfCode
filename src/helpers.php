<?php

declare(strict_types=1);

/**
 * Kleine Helfer, die in jedem Snip automatisch verfügbar sind.
 */

if (!function_exists('dump')) {
    /**
     * Gibt einen oder mehrere Werte lesbar (als HTML) aus.
     */
    function dump(mixed ...$values): void
    {
        foreach ($values as $value) {
            echo '<pre class="dump">' . htmlspecialchars(
                print_r($value, true),
                ENT_QUOTES,
                'UTF-8',
            ) . '</pre>';
        }
    }
}

if (!function_exists('dd')) {
    /** Wie dump(), bricht danach aber ab. */
    function dd(mixed ...$values): never
    {
        dump(...$values);
        exit;
    }
}

if (!function_exists('e')) {
    /** HTML-sicheres Ausgeben. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
