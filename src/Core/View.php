<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Basic PHP template renderer with optional layout wrapping.
 */
final class View
{
    /**
     * @param string $templateDir Absolute path to templates directory.
     */
    public function __construct(
        private readonly string $templateDir,
    ) {}

    /**
     * Renders a template with optional layout.
     *
     * @param string $template Template path relative to template directory.
     * @param array<string,mixed> $data Variables exposed inside template.
     * @param string $layout Layout name, empty string disables layout.
     */
    public function render(string $template, array $data = [], string $layout = 'layout'): string
    {
        extract($data, EXTR_SKIP);

        ob_start();
        require $this->templateDir . '/' . $template . '.php';
        $content = ob_get_clean();

        if ($layout !== '') {
            ob_start();
            require $this->templateDir . '/' . $layout . '.php';
            return (string) ob_get_clean();
        }

        return (string) $content;
    }
}
