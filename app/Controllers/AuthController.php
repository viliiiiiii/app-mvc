<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Http\Request;
use App\Http\Response;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(
        App $app,
        Request $request,
        private AuthService $auth
    ) {
        parent::__construct($app, $request);
    }

    public function login(): Response
    {
        if ($this->auth->currentUser()) {
            $next = $this->request->input('next', '');
            $destination = '/index.php';

            if ($next) {
                $path = parse_url($next, PHP_URL_PATH);
                $query = parse_url($next, PHP_URL_QUERY);
                if (is_string($path) && str_starts_with($path, '/')) {
                    $destination = $path . ($query ? ('?' . $query) : '');
                }
            }

            return $this->redirect($destination);
        }

        $ip = $this->request->server('REMOTE_ADDR', 'unknown');
        $bucketKey = 'login_rl_' . $ip;
        $bucket = $_SESSION[$bucketKey] ?? ['count' => 0, 'until' => 0];
        $now = time();
        $cooldownActive = ($bucket['until'] ?? 0) > $now;
        $timeLeft = max(0, (int)($bucket['until'] ?? 0) - $now);

        $error = '';
        $next = (string)$this->request->input('next', '');
        $prefillEmail = (string)$this->request->input('email', '');

        if ($this->request->isPost()) {
            if ($cooldownActive) {
                $mins = (int)ceil($timeLeft / 60);
                $error = "Too many failed attempts. Try again in {$mins} minute" . ($mins === 1 ? '' : 's') . '.';
            } elseif (!verify_csrf_token($this->request->input(CSRF_TOKEN_NAME))) {
                $error = 'Invalid CSRF token.';
            } else {
                $honeypot = trim((string)$this->request->input('company', ''));
                if ($honeypot !== '') {
                    $error = 'Invalid credentials.';
                } else {
                    $email = trim((string)$this->request->input('email', ''));
                    $password = (string)$this->request->input('password', '');

                    if ($email === '' || $password === '') {
                        $error = 'Email and password are required.';
                    } elseif (!$this->auth->attempt($email, $password)) {
                        $bucket['count'] = (int)($bucket['count'] ?? 0) + 1;
                        if ($bucket['count'] >= 5) {
                            $bucket['until'] = $now + 5 * 60;
                            $bucket['count'] = 0;
                        }
                        $_SESSION[$bucketKey] = $bucket;
                        $error = 'Invalid credentials.';
                    } else {
                        unset($_SESSION[$bucketKey]);

                        $destination = '/index.php';
                        if ($next) {
                            $path = parse_url($next, PHP_URL_PATH);
                            $query = parse_url($next, PHP_URL_QUERY);
                            if (is_string($path) && str_starts_with($path, '/')) {
                                $destination = $path . ($query ? ('?' . $query) : '');
                            }
                        }

                        return $this->redirectWithMessage($destination, 'Welcome back!');
                    }
                }
            }
        }

        return $this->view('auth/login', [
            'title' => 'Login',
            'error' => $error,
            'next' => $next,
            'prefillEmail' => $prefillEmail,
            'cooldownActive' => $cooldownActive,
            'timeLeft' => $timeLeft,
        ], 'layouts/guest');
    }

    public function logout(): Response
    {
        $this->auth->logout();

        return $this->redirectWithMessage('/login.php', 'You have been signed out.', 'success');
    }
}
