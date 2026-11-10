<?php
/**
 * DRA. LAURA FERREIRA | ROTEADOR DE PRODUÇÃO E DESENVOLVIMENTO
 * Execução: php -S 0.0.0.0:${PORT:-10000} router.php
 */

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// 0. Bloqueio de segurança para path traversal, diretórios internos, arquivos ocultos e extensões sensíveis
$blockedPattern = '#(\.\.|^/(data|php|includes)(/|$)|/\.(?!well-known)|(\.(json|lock|md|sql|env|yml|yaml|sh|bak|log)|Dockerfile|router\.php)$)#i';
if (preg_match($blockedPattern, $uri)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    echo '403 Forbidden';
    return true;
}

// Headers globais de segurança para todas as respostas processadas pelo PHP
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// 1. Arquivos estáticos reais (CSS, JS, Imagens, Fontes, robots.txt) com Cache HTTP, ETag e GZIP
$fullPath = __DIR__ . $uri;
if ($uri !== '/' && file_exists($fullPath) && !is_dir($fullPath)) {
    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    if ($ext !== 'php') {
        $mimeMap = [
            'css'   => 'text/css; charset=utf-8',
            'js'    => 'application/javascript; charset=utf-8',
            'svg'   => 'image/svg+xml',
            'webp'  => 'image/webp',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'ico'   => 'image/x-icon',
            'woff'  => 'font/woff',
            'woff2' => 'font/woff2',
            'txt'   => 'text/plain; charset=utf-8',
            'xml'   => 'application/xml; charset=utf-8'
        ];

        if (isset($mimeMap[$ext])) {
            $mtime = filemtime($fullPath) ?: time();
            $etag = '"' . md5($fullPath . ':' . $mtime) . '"';

            header('Content-Type: ' . $mimeMap[$ext]);
            header('ETag: ' . $etag);
            header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');

            if ($ext === 'txt' || $ext === 'xml') {
                header('Cache-Control: public, max-age=3600');
            } else {
                header('Cache-Control: public, max-age=31536000, immutable');
            }

            if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag) {
                http_response_code(304);
                return true;
            }

            // Comprime ativos textuais (CSS, JS, SVG, TXT, XML) via GZIP quando suportado
            $compressible = in_array($ext, ['css', 'js', 'svg', 'txt', 'xml'], true);
            $acceptGzip = isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false;
            if ($compressible && $acceptGzip && extension_loaded('zlib')) {
                $raw = file_get_contents($fullPath);
                if ($raw !== false) {
                    $gz = gzencode($raw, 6);
                    if ($gz !== false) {
                        header('Content-Encoding: gzip');
                        header('Vary: Accept-Encoding');
                        header('Content-Length: ' . strlen($gz));
                        echo $gz;
                        return true;
                    }
                }
            }

            header('Content-Length: ' . filesize($fullPath));
            readfile($fullPath);
            return true;
        }

        return false;
    }
}

// Ativa compressão GZIP para respostas dinâmicas (HTML/XML/JSON) quando suportada
if (!headers_sent() && extension_loaded('zlib') && !ini_get('zlib.output_compression')) {
    if (isset($_SERVER['HTTP_ACCEPT_ENCODING']) && strpos($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip') !== false) {
        ob_start('ob_gzhandler');
    }
}

// 2. Rota raiz
if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return;
}

// 3. Rotas amigáveis mapeadas
$routes = [
    '/admin' => '/admin.php',
    '/admin/' => '/admin.php',
    '/login' => '/login.php',
    '/login/' => '/login.php',
    '/logout' => '/admin.php',
    '/sitemap.xml' => '/sitemap.php',
    '/robots.txt' => '/robots.txt',
    '/artigos' => '/artigos/index.php',
    '/artigos/' => '/artigos/index.php',
    '/artigos/pagou-pelo-tratamento-reembolso' => '/artigos/pagou-pelo-tratamento-reembolso.php',
    '/artigos/autismo-e-planos-de-saude' => '/artigos/autismo-e-planos-de-saude.php',
    '/artigos/reajuste-plano-de-saude-quando-questionar' => '/artigos/reajuste-plano-de-saude-quando-questionar.php',
    '/artigos/custos-plano-coparticipacao' => '/artigos/custos-plano-coparticipacao.php',
    '/artigos/medicamento-alto-custo-o-que-fazer' => '/artigos/medicamento-alto-custo-o-que-fazer.php',
    '/artigos/cirurgia-urgente-sem-especialista' => '/artigos/cirurgia-urgente-sem-especialista.php',
    '/artigos/plano-negou-cirurgia' => '/artigos/plano-negou-cirurgia.php',
    '/artigos/medicamentos-alto-custo' => '/artigos/medicamentos-alto-custo.php',
    '/artigos/reajuste-faixa-etaria' => '/artigos/reajuste-faixa-etaria.php',
    '/politica-de-cookies' => '/politica-de-cookies.php',
    '/politica-de-cookies/' => '/politica-de-cookies.php',
    '/politica-de-privacidade' => '/politica-de-cookies.php',
    '/cookies' => '/politica-de-cookies.php',
    '/privacidade' => '/politica-de-cookies.php'
];

// Rota dinâmica para artigos do blog: /artigos/{slug}
if (preg_match('#^/artigos/([^/]+)/?$#', $uri, $matches)) {
    $slug = $matches[1];
    if ($slug !== 'index' && $slug !== 'index.php') {
        $_GET['slug'] = $slug;
        require __DIR__ . '/artigos/post.php';
        return;
    }
}

if (isset($routes[$uri])) {
    $target = __DIR__ . $routes[$uri];
    if (file_exists($target)) {
        if (substr($target, -4) === '.php') {
            require $target;
        } else {
            readfile($target);
        }
        return;
    }
}

// 4. Se for diretório com index.php
if (is_dir($fullPath) && file_exists(rtrim($fullPath, '/') . '/index.php')) {
    require rtrim($fullPath, '/') . '/index.php';
    return;
}

// 5. Se terminar em .php e o arquivo existir
if (file_exists($fullPath . '.php')) {
    require $fullPath . '.php';
    return;
}

// Fallback com status 404 para URLs inexistentes (evita Soft 404 e conteúdo duplicado no Google)
http_response_code(404);
header('X-Robots-Tag: noindex, nofollow');
require __DIR__ . '/index.php';
