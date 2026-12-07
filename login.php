<?php
/**
 * DRA. LAURA FERREIRA | LOGIN DO PAINEL CMS
 */
require_once __DIR__ . '/php/supabase.php';

if (verificar_sessao_admin()) {
    header('Location: /admin');
    exit;
}

if (!headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: DENY');
}

$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
    $password = trim($_POST['password'] ?? '');

    // Proteção contra força bruta (limite de 5 tentativas por janela de 10 minutos)
    $now = time();
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = ['count' => 0, 'first_at' => $now];
    } elseif ($now - ($_SESSION['login_attempts']['first_at'] ?? 0) > 600) {
        $_SESSION['login_attempts'] = ['count' => 0, 'first_at' => $now];
    }

    if (($_SESSION['login_attempts']['count'] ?? 0) >= 5) {
        $errorMessage = 'Muitas tentativas de login. Aguarde alguns minutos antes de tentar novamente.';
    } elseif (empty($email) || empty($password)) {
        $errorMessage = 'Por favor, preencha o e-mail e a senha.';
    } else {
        $authenticated = false;

        // 1. Verificação com credenciais administrativas (padrão ou configuradas no painel)
        if (validar_credenciais_admin($email, $password)) {
            $authenticated = true;
        }

        // 2. Se não foi pela mestre, tenta autenticar via Supabase Auth
        if (!$authenticated) {
            $authRes = supabase_request('auth/v1/token?grant_type=password', 'POST', [
                'email' => $email,
                'password' => $password
            ]);

            if ($authRes && !empty($authRes['access_token'])) {
                $authenticated = true;
                $_SESSION['laura_supabase_token'] = $authRes['access_token'];
            }
        }

        if ($authenticated) {
            unset($_SESSION['login_attempts']);
            iniciar_sessao_admin($email);
            header('Location: /admin');
            exit;
        } else {
            $_SESSION['login_attempts']['count'] = ($_SESSION['login_attempts']['count'] ?? 0) + 1;
            $errorMessage = 'E-mail ou senha incorretos. Verifique suas credenciais.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Painel CMS • Dra. Laura Ferreira Advocacia</title>
    <link rel="icon" href="/assets/logo_1.png" type="image/png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/css/variables.css">
    <link rel="stylesheet" href="/css/global.css">
    
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #101924 0%, #182434 50%, #0F1621 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-body);
            color: #F6F5F0;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(181, 161, 136, 0.15) 0%, transparent 70%);
            top: -150px;
            right: -150px;
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(181, 161, 136, 0.1) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
            border-radius: 50%;
            pointer-events: none;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: rgba(24, 36, 52, 0.85);
            border: 1px solid rgba(181, 161, 136, 0.35);
            border-radius: 16px;
            padding: 2.75rem 2.25rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 40px rgba(181, 161, 136, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            position: relative;
            z-index: 2;
            box-sizing: border-box;
            margin: 1.5rem;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .login-logo {
            max-height: 72px;
            width: auto;
            display: block;
            margin: 0 auto 1.25rem auto;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
        }

        .login-brand h1 {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            margin: 0;
            color: #F6F5F0;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .login-brand p {
            font-size: 0.75rem;
            color: #B5A188;
            margin: 0.35rem 0 0;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 600;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #E2E8F0;
        }

        .form-input {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 8px;
            background: rgba(16, 25, 36, 0.7);
            border: 1px solid rgba(181, 161, 136, 0.3);
            color: #F6F5F0;
            font-size: 0.95rem;
            outline: none;
            box-sizing: border-box;
            transition: all 0.25s ease;
            font-family: inherit;
        }

        .form-input:focus {
            border-color: #B5A188;
            box-shadow: 0 0 0 3px rgba(181, 161, 136, 0.2);
            background: rgba(16, 25, 36, 0.95);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .btn-submit {
            width: 100%;
            padding: 0.95rem;
            background: linear-gradient(135deg, #B5A188 0%, #9E8B73 100%);
            color: #182434;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 0.5rem;
            box-shadow: 0 4px 14px rgba(181, 161, 136, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(181, 161, 136, 0.45);
            background: linear-gradient(135deg, #C5B29B 0%, #B5A188 100%);
        }

        .error-alert {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #FCA5A5;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #94A3B8;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #B5A188;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-brand">
            <img src="/assets/logo_3.png" alt="Dra. Laura Ferreira Advocacia" class="login-logo">
            <h1>Painel do Blog</h1>
            <p>Gerenciamento de Conteúdo Jurídico</p>
        </div>

        <?php if (!empty($errorMessage)): ?>
            <div class="error-alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span><?= htmlspecialchars($errorMessage) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login">
            <div class="form-group">
                <label for="email" class="form-label">E-mail de Acesso</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="admin@lauraferreira.adv.br" required autofocus value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">
                Entrar no Painel
            </button>
        </form>

        <a href="/" class="back-link">← Voltar para o site</a>
    </div>

</body>
</html>
