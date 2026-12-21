<?php

declare(strict_types=1);


/**
 * SIAKAD Digital — Politeknik LP3I Jakarta (Kampus Pengembangan)
 *
 * @author    Muhammad Ikhsan Habibie
 * @copyright Copyright (c) 2026 Muhammad Ikhsan Habibie. All Rights Reserved.
 * @license   Proprietary — Hak Cipta Dilindungi Undang-Undang.
 */
namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler, array $roles = []): void
    {
        $this->addRoute('GET', $pattern, $handler, $roles);
    }

    public function post(string $pattern, array $handler, array $roles = []): void
    {
        $this->addRoute('POST', $pattern, $handler, $roles);
    }

    private function addRoute(string $method, string $pattern, array $handler, array $roles): void
    {
        $regex = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
            'roles' => $roles,
        ];
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = current_path();
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            if ($method === 'POST') {
                if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
                    http_response_code(419);
                    $layout = Auth::check() ? 'app' : 'auth';
                    echo View::render('errors/419', ['title' => 'Sesi Formulir Kedaluwarsa (419)'], $layout);
                    return;
                }
            }

            if (!empty($route['roles'])) {
                if (!Auth::check()) {
                    Flash::set('warning', 'Silakan login terlebih dahulu untuk mengakses sistem.');
                    redirect('/login/mahasiswa');
                }
                if (!in_array('*', $route['roles'], true) && !Auth::hasRole(...$route['roles'])) {
                    http_response_code(403);
                    echo View::render('errors/403', ['title' => 'Akses Ditolak (403)']);
                    return;
                }
            }

            $params = array_filter($matches, static fn ($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
            [$controllerClass, $action] = $route['handler'];
            $controller = new $controllerClass();
            $result = $controller->$action(...array_values($params));
            if (is_string($result)) {
                echo $result;
            }
            return;
        }

        http_response_code(404);
        $layout = Auth::check() ? 'app' : 'auth';
        echo View::render('errors/404', ['title' => 'Halaman Tidak Ditemukan (404)'], $layout);
    }
}
