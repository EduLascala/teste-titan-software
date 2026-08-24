<?php

/**
 * Front Controller — JM Informática
 *
 * Ponto de entrada único da aplicação.
 * Carrega o autoloader, inicia a sessão e despacha a requisição
 * para o controller apropriado com base em REQUEST_URI e REQUEST_METHOD.
 */

declare(strict_types=1);

// ── Bootstrap ────────────────────────────────────────────────
require __DIR__ . '/../config/autoload.php';

session_start();

// ── Roteador ─────────────────────────────────────────────────

// Normaliza a URI: remove query string e barra final
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

/**
 * Tenta casar a URI com um padrão que possua segmentos dinâmicos ({id}).
 * Retorna o array de matches ou false.
 */
function matchRoute(string $pattern, string $uri): array|false
{
    $regex = preg_replace('/\{[^}]+\}/', '(\d+)', $pattern);
    $regex = '#^' . $regex . '$#';
    if (preg_match($regex, $uri, $matches)) {
        array_shift($matches); // remove match completo
        return $matches;
    }
    return false;
}

// ── Tabela de rotas ──────────────────────────────────────────
//  [método, padrão, controller, action]
$routes = [
    ['GET',  '/',                           'Auth',      'showLogin'],
    ['GET',  '/login',                      'Auth',      'showLogin'],
    ['POST', '/login',                      'Auth',      'doLogin'],
    ['GET',  '/logout',                     'Auth',      'doLogout'],
    
    // Adicione estas duas rotas para o cadastro de usuários:
    ['GET',  '/register',                   'Auth',      'showRegister'],
    ['POST', '/register',                   'Auth',      'doRegister'],
    
    ['GET',  '/dashboard',                  'Dashboard', 'index'],
    ['GET',  '/dashboard/create',           'Dashboard', 'create'],
    ['POST', '/dashboard/store',            'Dashboard', 'store'],
    ['GET',  '/dashboard/edit/{id}',        'Dashboard', 'edit'],
    ['POST', '/dashboard/update/{id}',      'Dashboard', 'update'],
    ['POST', '/dashboard/delete/{id}',      'Dashboard', 'delete'],
    ['POST', '/dashboard/finish/{id}',      'Dashboard', 'finish'],
];

// ── Despacho ─────────────────────────────────────────────────
$dispatched = false;

foreach ($routes as [$routeMethod, $pattern, $ctrl, $action]) {

    // Método HTTP deve coincidir
    if ($method !== $routeMethod) {
        continue;
    }

    // Testa rota estática primeiro (mais rápido)
    if ($pattern === $uri) {
        $controllerClass = 'App\\Controllers\\' . $ctrl . 'Controller';
        $controller      = new $controllerClass();
        $controller->$action();
        $dispatched = true;
        break;
    }

    // Testa rota dinâmica (com parâmetros)
    if (str_contains($pattern, '{')) {
        $params = matchRoute($pattern, $uri);
        if ($params !== false) {
            $controllerClass = 'App\\Controllers\\' . $ctrl . 'Controller';
            $controller      = new $controllerClass();
            $controller->$action((int) $params[0]);
            $dispatched = true;
            break;
        }
    }
}

// ── 404 ──────────────────────────────────────────────────────
if (!$dispatched) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="pt-BR"><head>
        <meta charset="UTF-8">
        <title>404 — JM Informática</title>
        <style>
            body { font-family: sans-serif; background:#0f1117; color:#e2e8f0;
                   display:flex; flex-direction:column; align-items:center;
                   justify-content:center; min-height:100vh; }
            h1 { font-size:5rem; color:#6c63ff; margin:0; }
            p  { color:#64748b; margin:.5rem 0 1.5rem; }
            a  { color:#6c63ff; }
        </style>
    </head><body>
        <h1>404</h1>
        <p>Página não encontrada.</p>
        <a href="/">← Voltar ao início</a>
    </body></html>';
}
