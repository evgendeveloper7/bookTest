<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Form\LoginForm;
use App\Form\RegisterForm;
use App\Service\AuthService;

/**
 * Handles authentication and registration HTTP endpoints.
 */
final class AuthController
{
    /**
     * @param array{id:int,login:string}|null $user Current authenticated user.
     */
    public function __construct(
        private readonly View $view,
        private readonly AuthService $authService,
        private readonly LoginForm $loginForm,
        private readonly RegisterForm $registerForm,
        private readonly ?array $user,
    ) {}

    /**
     * Renders login page.
     *
     * @param array<string,mixed> $params
     */
    public function loginPage(array $params = []): void
    {
        if ($this->user !== null) {
            header('Location: /contacts');
            exit;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        echo $this->view->render('auth/login', [
            'errors' => [],
            'old'    => [],
            'flash'  => $flash,
        ]);
    }

    /**
     * Renders registration page.
     *
     * @param array<string,mixed> $params
     */
    public function registerPage(array $params = []): void
    {
        if ($this->user !== null) {
            header('Location: /contacts');
            exit;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        echo $this->view->render('auth/register', [
            'errors' => [],
            'old'    => [],
            'flash'  => $flash,
        ]);
    }

    /**
     * Processes registration form submit.
     *
     * @param array<string,mixed> $params
     */
    public function register(array $params = []): void
    {
        $this->registerForm->loadFromPost($_POST);
        $isValid = $this->registerForm->validate();
        $data = $this->registerForm->data();

        if (!$isValid) {
            echo $this->view->render('auth/register', [
                'errors' => $this->registerForm->errors(),
                'old'    => $data,
                'flash'  => null,
            ]);
            return;
        }

        $created = $this->authService->register($data['login'], $data['email'], $data['password']);
        if (!$created) {
            echo $this->view->render('auth/register', [
                'errors' => ['common' => 'Користувач із таким логіном або email вже існує.'],
                'old'    => $data,
                'flash'  => null,
            ]);
            return;
        }

        $_SESSION['flash'] = 'Реєстрація успішна. Увійдіть до системи.';
        header('Location: /login');
        exit;
    }

    /**
     * Processes login form submit.
     *
     * @param array<string,mixed> $params
     */
    public function login(array $params = []): void
    {
        $this->loginForm->loadFromPost($_POST);
        $isValid = $this->loginForm->validate();
        $data = $this->loginForm->data();

        if (!$isValid) {
            echo $this->view->render('auth/login', [
                'errors' => $this->loginForm->errors(),
                'old'    => $data,
                'flash'  => null,
            ]);
            return;
        }

        $token = $this->authService->login($data['login'], $data['password']);
        if ($token === null) {
            echo $this->view->render('auth/login', [
                'errors' => ['common' => 'Невірний логін/email або пароль.'],
                'old'    => $data,
                'flash'  => null,
            ]);
            return;
        }

        setcookie('token', $token, [
            'expires'  => time() + 86400,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        header('Location: /contacts');
        exit;
    }

    /**
     * Clears auth cookie and redirects to login page.
     *
     * @param array<string,mixed> $params
     */
    public function logout(array $params = []): void
    {
        setcookie('token', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $_SESSION['flash'] = 'Ви вийшли з облікового запису.';
        header('Location: /login');
        exit;
    }
}
