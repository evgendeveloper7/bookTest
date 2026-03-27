<?php

declare(strict_types=1);

namespace App\Core;

use App\Controller\AuthController;
use App\Controller\ContactController;
use App\Form\ContactForm;
use App\Form\LoginForm;
use App\Form\RegisterForm;
use App\Middleware\AuthMiddleware;
use App\Repository\ContactRepository;
use App\Repository\UserRepository;
use App\Service\AuthService;
use App\Service\JwtService;
use RuntimeException;
use PDO;

/**
 * Application bootstrap and request lifecycle coordinator.
 *
 * Responsibilities:
 * - route registration,
 * - request dispatching,
 * - dependency assembly for controllers,
 * - auth gate for protected routes.
 */
final class App
{
    private Router $router;
    private View   $view;

    /**
     * @param array{
     *     db:array<string,string>,
     *     jwt:array{secret:string,ttl:int},
     *     upload:array{maxSize:int,allowedTypes:array<int,string>,dir:string}
     * } $config
     */
    public function __construct(
        private readonly array $config,
    ) {
        $this->router = new Router();
        $this->view   = new View(dirname(__DIR__, 2) . '/templates');
        $this->registerRoutes();
    }

    /**
     * Handles one HTTP request and prints response body.
     */
    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri    = rtrim((string) $uri, '/') ?: '/';

        $match = $this->router->resolve($method, $uri);

        if ($match === null) {
            http_response_code(404);
            echo $this->view->render('errors/404', [], 'layout');
            return;
        }

        $db  = Database::getInstance($this->config['db']);
        $jwt = new JwtService(
            $this->config['jwt']['secret'],
            $this->config['jwt']['ttl'],
        );

        $authMiddleware = new AuthMiddleware($jwt);
        $user           = $authMiddleware->getUser();

        [$controllerClass, $action] = $match['handler'];
        $params = $match['params'];

        if ($controllerClass === ContactController::class && $user === null) {
            header('Location: /login');
            exit;
        }

        $controller = $this->createController($controllerClass, $db, $jwt, $user);
        $controller->$action($params);
    }

    /**
     * Registers all public and protected routes.
     */
    private function registerRoutes(): void
    {
        $this->router->get('/', [AuthController::class, 'loginPage']);
        $this->router->get('/login', [AuthController::class, 'loginPage']);
        $this->router->post('/login', [AuthController::class, 'login']);
        $this->router->get('/register', [AuthController::class, 'registerPage']);
        $this->router->post('/register', [AuthController::class, 'register']);
        $this->router->post('/logout', [AuthController::class, 'logout']);

        $this->router->get('/contacts', [ContactController::class, 'index']);
        $this->router->post('/contacts', [ContactController::class, 'store']);
        $this->router->get('/contacts/{id}', [ContactController::class, 'show']);
        $this->router->get('/contacts/{id}/edit', [ContactController::class, 'edit']);
        $this->router->post('/contacts/{id}/update', [ContactController::class, 'update']);
        $this->router->post('/contacts/{id}/delete', [ContactController::class, 'delete']);
    }

    /**
     * Creates controller instances with required dependencies.
     *
     * @param class-string $class
     * @param array{id:int,login:string}|null $user
     *
     * @throws RuntimeException For unknown controller classes.
     */
    private function createController(string $class, PDO $db, JwtService $jwt, ?array $user): object
    {
        $userRepo    = new UserRepository($db);
        $contactRepo = new ContactRepository($db);
        $validator   = new Validator();
        $loginForm = new LoginForm($validator);
        $registerForm = new RegisterForm($validator);
        $contactForm = new ContactForm($validator);
        $authService = new AuthService($userRepo, $jwt);

        return match ($class) {
            AuthController::class => new AuthController(
                $this->view,
                $authService,
                $loginForm,
                $registerForm,
                $user,
            ),
            ContactController::class => new ContactController(
                $this->view,
                $contactRepo,
                $contactForm,
                $user,
                $this->config['upload'],
            ),
            default => throw new RuntimeException("Unknown controller: {$class}"),
        };
    }
}
