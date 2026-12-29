<?php

final class Router
{
    /** @var array<int, array{method:string, regex:string, handler:mixed}> */
    private $routes = [];

    public function get(string $pattern, $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, $handler): void
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }

        $regex = preg_replace_callback('/\{([a-zA-Z_]+)\}/', function ($matches) {
            return '(?P<' . $matches[1] . '>[^/]+)';
        }, $normalized);

        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (!is_int($key)) {
                    $params[$key] = rawurldecode($value);
                }
            }

            $handler = $route['handler'];
            if (is_string($handler) && strpos($handler, '@') !== false) {
                list($class, $action) = explode('@', $handler, 2);
                $handler = [new $class(), $action];
            }

            call_user_func_array($handler, array_values($params));
            return;
        }

        abort(404, 'The page you are looking for could not be found.');
    }
}
