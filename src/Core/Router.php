<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Lightweight HTTP router with path-parameter support.
 *
 * Supports route registration by HTTP method and route resolution
 * for URI templates like `/contacts/{id}`.
 */
final class Router
{
    /**
     * @var array<int, array{
     *     method:string,
     *     path:string,
     *     handler:array{0:class-string,1:string}
     * }>
     */
    private array $routes = [];

    /**
     * Registers a GET route.
     *
     * @param array{0:class-string,1:string} $handler
     */
    public function get(string $path, array $handler): self
    {
        return $this->addRoute('GET', $path, $handler);
    }

    /**
     * Registers a POST route.
     *
     * @param array{0:class-string,1:string} $handler
     */
    public function post(string $path, array $handler): self
    {
        return $this->addRoute('POST', $path, $handler);
    }

    /**
     * Resolves an incoming HTTP request.
     *
     * @return array{
     *     handler:array{0:class-string,1:string},
     *     params:array<string,string>
     * }|null
     */
    public function resolve(string $method, string $uri): ?array
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $regex   = '#^' . $pattern . '$#';

            if (preg_match($regex, $uri, $matches)) {
                $params = array_filter($matches, static fn(string $key): bool => !is_numeric($key), ARRAY_FILTER_USE_KEY);

                return [
                    'handler' => $route['handler'],
                    'params'  => $params,
                ];
            }
        }

        return null;
    }

    /**
     * Adds a route into internal route collection.
     *
     * @param array{0:class-string,1:string} $handler
     */
    private function addRoute(string $method, string $path, array $handler): self
    {
        $this->routes[] = compact('method', 'path', 'handler');

        return $this;
    }
}
