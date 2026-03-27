<?php

declare(strict_types=1);

/**
 * Escapes value for safe HTML output.
 *
 * @param string|null $value Raw value.
 *
 * @return string Escaped string safe for HTML context.
 */
if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}
