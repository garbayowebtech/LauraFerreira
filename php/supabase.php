<?php
/**
 * DRA. LAURA FERREIRA | CLIENTE SUPABASE REST (MULTI-TENANT)
 * Gerenciamento de dados e autenticação para o CMS do Blog
 */

if (!function_exists('load_env')) {
    function load_env(string $path): void {
        if (!file_exists($path)) return;
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || strpos($line, '#') === 0) continue;
            
            $parts = explode('=', $line, 2);
            if (count($parts) !== 2) continue;
            
            $name = trim($parts[0]);
            $value = trim($parts[1]);
            $value = preg_replace('/^([\'"])(.*)\1$/', '$2', $value);
            
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

load_env(__DIR__ . '/../.env');

define('SUPABASE_URL', getenv('SUPABASE_URL') ?: 'https://kvabnvaffykqempzeqpa.supabase.co');
define('SUPABASE_ANON_KEY', getenv('SUPABASE_ANON_KEY') ?: '');
define('TENANT_ID', getenv('TENANT_ID') ?: 'laura_ferreira');

// Cache local simples em pasta data/.cache
define('SUPABASE_CACHE_DIR', __DIR__ . '/../data/.cache');
define('SUPABASE_CACHE_TTL', 300); // 5 minutos

/**
 * Executa requisição HTTP à REST API do Supabase
 */
function supabase_request(string $endpoint, string $method = 'GET', $data = null, array $extraHeaders = []): ?array {
    $url = rtrim(SUPABASE_URL, '/') . '/' . ltrim($endpoint, '/');
    
    $headers = [
        'apikey: ' . SUPABASE_ANON_KEY,
        'Authorization: Bearer ' . SUPABASE_ANON_KEY,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ];
    
    if (!empty($extraHeaders)) {
        $headers = array_merge($headers, $extraHeaders);
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
    curl_setopt($ch, CURLOPT_TIMEOUT, $method === 'GET' ? 6 : 12);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    if ($data !== null && in_array($method, ['POST', 'PATCH', 'PUT'])) {
        $json = is_string($data) ? $data : json_encode($data, JSON_UNESCAPED_UNICODE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    if (PHP_VERSION_ID < 80500) { @curl_close($ch); }
    
    if ($error || $httpCode >= 400) {
        error_log("[Supabase Error {$httpCode}] {$method} {$url} - {$error} - Resp: {$response}");
        return null;
    }
    
    return json_decode($response, true);
}

/**
 * Consulta registros filtrando automaticamente pelo TENANT_ID
 */
function supabase_get(string $table, array $params = [], ?string $cacheKey = null): ?array {
    if (!isset($params['tenant_id'])) {
        $params['tenant_id'] = 'eq.' . TENANT_ID;
    }
    
    // Verifica cache se informado
    if ($cacheKey) {
        $cacheFile = SUPABASE_CACHE_DIR . '/' . md5($cacheKey) . '.json';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < SUPABASE_CACHE_TTL)) {
            $cached = @file_get_contents($cacheFile);
            if ($cached !== false) {
                $decoded = json_decode($cached, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }
        }
    }
    
    $query = http_build_query($params);
    $endpoint = "rest/v1/{$table}" . ($query ? "?{$query}" : '');
    $res = supabase_request($endpoint, 'GET');
    
    if ($res !== null && $cacheKey) {
        if (!is_dir(SUPABASE_CACHE_DIR)) {
            @mkdir(SUPABASE_CACHE_DIR, 0755, true);
        }
        @file_put_contents(SUPABASE_CACHE_DIR . '/' . md5($cacheKey) . '.json', json_encode($res));
    }
    
    return $res;
}

/**
 * Insere registro garantindo o TENANT_ID
 */
function supabase_post(string $table, array $data): ?array {
    $data['tenant_id'] = TENANT_ID;
    
    // Limpa cache da tabela
    supabase_clear_cache();
    
    return supabase_request("rest/v1/{$table}", 'POST', $data);
}

/**
 * Atualiza registros restringindo ao TENANT_ID
 */
function supabase_patch(string $table, array $filterParams, array $data): ?array {
    $filterParams['tenant_id'] = 'eq.' . TENANT_ID;
    $query = http_build_query($filterParams);
    
    // Limpa cache da tabela
    supabase_clear_cache();
    
    return supabase_request("rest/v1/{$table}?{$query}", 'PATCH', $data);
}

/**
 * Deleta registros restringindo ao TENANT_ID
 */
function supabase_delete(string $table, array $filterParams): ?array {
    $filterParams['tenant_id'] = 'eq.' . TENANT_ID;
    $query = http_build_query($filterParams);
    
    // Limpa cache
    supabase_clear_cache();
    
    return supabase_request("rest/v1/{$table}?{$query}", 'DELETE');
}

/**
 * Limpa arquivos de cache local
 */
function supabase_clear_cache(): void {
    if (is_dir(SUPABASE_CACHE_DIR)) {
        $files = glob(SUPABASE_CACHE_DIR . '/*.json');
        foreach ($files as $file) {
            @unlink($file);
        }
    }
}

/**
 * Upload de imagem para o Supabase Storage ou fallback local
 */
function supabase_upload_storage(string $bucket, string $remotePath, string $fileTmpPath, string $mimeType): ?string {
    $url = rtrim(SUPABASE_URL, '/') . "/storage/v1/object/{$bucket}/{$remotePath}";
    $fileData = @file_get_contents($fileTmpPath);
    if (!$fileData) return null;
    
    $headers = [
        'apikey: ' . SUPABASE_ANON_KEY,
        'Authorization: Bearer ' . SUPABASE_ANON_KEY,
        'Content-Type: ' . $mimeType,
        'x-upsert: true'
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fileData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if (PHP_VERSION_ID < 80500) { @curl_close($ch); }
    
    if ($httpCode >= 200 && $httpCode < 300) {
        return rtrim(SUPABASE_URL, '/') . "/storage/v1/object/public/{$bucket}/{$remotePath}";
    }
    
    return null;
}

/**
 * Sessão Administrativa do CMS com Cookies Seguros (HttpOnly & SameSite)
 */
function iniciar_ou_retomar_sessao_segura(): void {
    if (session_status() === PHP_SESSION_NONE) {
        if (!headers_sent()) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }
        session_start();
    }
}

function verificar_sessao_admin(): bool {
    iniciar_ou_retomar_sessao_segura();
    return !empty($_SESSION['laura_admin_authenticated']);
}

function iniciar_sessao_admin(string $userEmail = 'admin@lauraferreira.adv.br'): void {
    iniciar_ou_retomar_sessao_segura();
    if (!headers_sent()) {
        @session_regenerate_id(true);
    }
    $_SESSION['laura_admin_authenticated'] = true;
    $_SESSION['laura_admin_user'] = $userEmail;
    $_SESSION['laura_admin_login_time'] = time();
}

function encerrar_sessao_admin(): void {
    iniciar_ou_retomar_sessao_segura();
    $_SESSION = [];
    if (ini_get('session.use_cookies') && !headers_sent()) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

/**
 * Gerenciamento de Credenciais Administrativas (Login e Senha)
 */
define('ADMIN_CREDENTIALS_FILE', __DIR__ . '/../data/admin_credentials.json');

function obter_credenciais_admin(): array {
    $default = [
        'emails' => ['admin@lauraferreira.adv.br', 'lauraferreraadv@gmail.com'],
        'primary_email' => 'admin@lauraferreira.adv.br',
        'password_hash' => '',
        'updated_at' => null
    ];

    if (file_exists(ADMIN_CREDENTIALS_FILE)) {
        $raw = @file_get_contents(ADMIN_CREDENTIALS_FILE);
        if ($raw) {
            $data = json_decode($raw, true);
            if (is_array($data) && !empty($data['password_hash'])) {
                return array_merge($default, $data);
            }
        }
    }

    $default['password_hash'] = password_hash('laura@2026', PASSWORD_DEFAULT);
    return $default;
}

function validar_credenciais_admin(string $email, string $password): bool {
    $email = strtolower(trim($email));
    $creds = obter_credenciais_admin();

    $allowedEmails = array_map('strtolower', $creds['emails'] ?? []);
    if (!empty($creds['primary_email'])) {
        $allowedEmails[] = strtolower($creds['primary_email']);
    }

    if (!in_array($email, $allowedEmails, true)) {
        return false;
    }

    return password_verify($password, $creds['password_hash']);
}

function salvar_credenciais_admin(?string $newEmail = null, ?string $newPasswordHash = null): bool {
    $creds = obter_credenciais_admin();

    if ($newEmail !== null && filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $newEmail = strtolower(trim($newEmail));
        $creds['primary_email'] = $newEmail;
        $creds['emails'] = [$newEmail];
    }

    if ($newPasswordHash !== null && !empty($newPasswordHash)) {
        $creds['password_hash'] = $newPasswordHash;
    }

    $creds['updated_at'] = date('c');

    $dir = dirname(ADMIN_CREDENTIALS_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    return @file_put_contents(ADMIN_CREDENTIALS_FILE, json_encode($creds, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}
