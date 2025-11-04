<?php

namespace App\Core;

use App\Http\Response;
use RuntimeException;

class View
{
    public function __construct(private App $app, private string $basePath)
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = [], ?string $layout = null, int $status = 200, array $headers = []): Response
    {
        $layout ??= $this->app->config('view.layout');
        $templatePath = $this->resolvePath($template);

        if (!file_exists($templatePath)) {
            throw new RuntimeException("View template not found: {$template}");
        }

        $data['app'] = $this->app;
        $data['config'] = $this->app->config();

        extract($data, EXTR_SKIP);

        ob_start();
        include $templatePath;
        $content = ob_get_clean() ?: '';

        if ($layout === null) {
            return new Response($content, $status, $headers + ['Content-Type' => 'text/html; charset=UTF-8']);
        }

        $layoutPath = $this->resolvePath($layout);
        if (!file_exists($layoutPath)) {
            throw new RuntimeException("Layout not found: {$layout}");
        }

        ob_start();
        include $layoutPath;
        $html = ob_get_clean() ?: '';

        return new Response($html, $status, $headers + ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    private function resolvePath(string $view): string
    {
        $view = str_replace('.', '/', $view);
        if (!str_ends_with($view, '.php')) {
            $view .= '.php';
        }

        return rtrim($this->basePath, '/') . '/' . ltrim($view, '/');
    }
}
