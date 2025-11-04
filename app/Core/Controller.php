<?php

namespace App\Core;

use App\Http\Request;
use App\Http\Response;

abstract class Controller
{
    public function __construct(protected App $app, protected Request $request)
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function view(string $template, array $data = [], ?string $layout = null, int $status = 200, array $headers = []): Response
    {
        return $this->app->make(View::class)->render($template, $data, $layout, $status, $headers);
    }

    protected function json(mixed $payload, int $status = 200, array $headers = []): Response
    {
        $headers = ['Content-Type' => 'application/json; charset=UTF-8'] + $headers;

        return new Response(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $status, $headers);
    }

    protected function redirect(string $location, int $status = 302): Response
    {
        return new Response('', $status, ['Location' => $location]);
    }

    protected function forbidden(string $message = 'Forbidden'): Response
    {
        return new Response($message, 403, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    protected function redirectWithMessage(string $location, string $message, string $type = 'success', int $status = 302): Response
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type,
        ];

        return $this->redirect($location, $status);
    }
}
