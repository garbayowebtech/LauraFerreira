<?php
/**
 * DRA. LAURA FERREIRA | PAINEL CMS DO BLOG (MULTI-TENANT SUPABASE)
 */
require_once __DIR__ . '/php/supabase.php';

// Proteção de acesso
if (!verificar_sessao_admin()) {
    header('Location: /login');
    exit;
}

if (!headers_sent()) {
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate');
}

// Token CSRF da sessão administrativa
if (empty($_SESSION['laura_csrf_token'])) {
    $_SESSION['laura_csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['laura_csrf_token'];

// Ações de Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    encerrar_sessao_admin();
    header('Location: /login');
    exit;
}

// Feedback Messages & Aba Ativa
$feedbackSuccess = '';
$feedbackError = '';
$activeTab = 'tab-articles';

$adminCreds = obter_credenciais_admin();
$currentAdminEmail = $_SESSION['laura_admin_user'] ?? ($adminCreds['primary_email'] ?? 'admin@lauraferreira.adv.br');

// Arquivos auxiliares locais para rascunhos e confirmações pendentes
$draftsLocalFile = __DIR__ . '/data/cms_drafts.json';
$pendingChangeFile = __DIR__ . '/data/pending_credential_change.json';

function carregar_rascunhos_locais(string $file): array {
    if (!file_exists($file)) return [];
    $raw = @file_get_contents($file);
    $data = $raw ? json_decode($raw, true) : [];
    return is_array($data) ? $data : [];
}

function salvar_rascunhos_locais(string $file, array $drafts): void {
    $dir = dirname($file);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    @file_put_contents($file, json_encode(array_values($drafts), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function carregar_alteracao_pendente(string $file): ?array {
    if (!empty($_SESSION['laura_pending_change'])) {
        $p = $_SESSION['laura_pending_change'];
        if (($p['expires_at'] ?? 0) >= time()) {
            return $p;
        }
        unset($_SESSION['laura_pending_change']);
    }
    if (file_exists($file)) {
        $raw = @file_get_contents($file);
        $p = $raw ? json_decode($raw, true) : null;
        if (is_array($p) && ($p['expires_at'] ?? 0) >= time()) {
            $_SESSION['laura_pending_change'] = $p;
            return $p;
        }
        @unlink($file);
    }
    return null;
}

function salvar_alteracao_pendente(string $file, array $data): void {
    $_SESSION['laura_pending_change'] = $data;
    $dir = dirname($file);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function limpar_alteracao_pendente(string $file): void {
    unset($_SESSION['laura_pending_change']);
    if (file_exists($file)) @unlink($file);
}

// Confirmação via Link de E-mail (GET)
if (isset($_GET['action']) && $_GET['action'] === 'confirm_change' && !empty($_GET['token'])) {
    $activeTab = 'tab-settings';
    $pending = carregar_alteracao_pendente($pendingChangeFile);
    $token = trim($_GET['token']);

    if (!$pending) {
        $feedbackError = 'Nenhuma solicitação pendente encontrada ou o link de confirmação expirou.';
    } elseif (!hash_equals($pending['token'] ?? '', $token)) {
        $feedbackError = 'Token de confirmação inválido.';
    } else {
        if ($pending['type'] === 'email') {
            if (salvar_credenciais_admin($pending['new_email'], null)) {
                $_SESSION['laura_admin_user'] = $pending['new_email'];
                $currentAdminEmail = $pending['new_email'];
                $feedbackSuccess = "E-mail de login alterado e confirmado com sucesso para {$pending['new_email']}!";
            } else {
                $feedbackError = 'Erro ao salvar o novo e-mail de login.';
            }
        } elseif ($pending['type'] === 'password') {
            if (salvar_credenciais_admin(null, $pending['new_password_hash'])) {
                $feedbackSuccess = 'Sua senha de acesso ao CMS foi alterada e confirmada por e-mail com sucesso!';
            } else {
                $feedbackError = 'Erro ao salvar a nova senha.';
            }
        }
        limpar_alteracao_pendente($pendingChangeFile);
        $adminCreds = obter_credenciais_admin();
    }
}

// ==============================================================================
// PROCESSAMENTO DE FORMULÁRIOS
// ==============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedCsrf = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals($csrfToken, $submittedCsrf)) {
        $feedbackError = 'Sessão expirada ou token de segurança inválido. Atualize a página e tente novamente.';
        $action = '';
    } else {
        $action = $_POST['action'] ?? '';
    }

    // 1. SALVAR / EDITAR ARTIGO (PUBLICADO OU RASCUNHO)
    if ($action === 'save_post') {
        $postId = trim($_POST['post_id'] ?? '');
        $titulo = trim($_POST['titulo'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $subtitulo = trim($_POST['subtitulo'] ?? '');
        $conteudo = trim($_POST['conteudo'] ?? '');
        $categoriaSlug = trim($_POST['categoria_slug'] ?? 'direito-dos-planos');
        // Cálculo automático de tempo de leitura através da contagem de caracteres
        $charCount = mb_strlen(strip_tags($conteudo));
        $tempoLeitura = max(1, (int)ceil($charCount / 900));
        $status = in_array($_POST['status'] ?? '', ['publicado', 'rascunho']) ? $_POST['status'] : 'publicado';
        $palavrasChave = trim($_POST['palavras_chave'] ?? '');
        $imagemCapa = trim($_POST['imagem_capa'] ?? '');

        $activeTab = ($status === 'rascunho') ? 'tab-drafts' : 'tab-articles';

        // Upload de Imagem de Capa se enviada
        if (!empty($_FILES['capa_upload']['name']) && $_FILES['capa_upload']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['capa_upload'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $imgInfo = @getimagesize($file['tmp_name']);
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            
            if (in_array($ext, $allowed, true) && $imgInfo && in_array($imgInfo['mime'] ?? '', $allowedMimes, true)) {
                $fileName = 'capa_' . time() . '_' . substr(md5(uniqid('', true)), 0, 8) . '.' . $ext;
                $remotePath = TENANT_ID . '/' . $fileName;
                
                // Tenta Supabase Storage
                $uploadedUrl = supabase_upload_storage('cms-uploads', $remotePath, $file['tmp_name'], $imgInfo['mime']);
                
                if ($uploadedUrl) {
                    $imagemCapa = $uploadedUrl;
                } else {
                    // Fallback para pasta local /assets/artigos/
                    $targetDir = __DIR__ . '/assets/artigos';
                    if (!is_dir($targetDir)) @mkdir($targetDir, 0755, true);
                    $targetFile = $targetDir . '/' . $fileName;
                    if (@move_uploaded_file($file['tmp_name'], $targetFile)) {
                        $imagemCapa = '/assets/artigos/' . $fileName;
                    }
                }
            }
        }

        if (empty($titulo) || empty($conteudo)) {
            $feedbackError = 'O título e o conteúdo do artigo são obrigatórios.';
            $activeTab = 'tab-editor';
        } else {
            // Gera slug automaticamente a partir do título caso vazio
            if (empty($slug)) {
                $slug = preg_replace('~[^\pL\d]+~u', '-', $titulo);
                $slug = @iconv('utf-8', 'us-ascii//TRANSLIT', $slug) ?: $slug;
                $slug = preg_replace('~[^-\w]+~', '', $slug);
                $slug = trim($slug, '-');
                $slug = strtolower($slug);
            }

            $postData = [
                'titulo' => $titulo,
                'slug' => $slug,
                'subtitulo' => $subtitulo,
                'conteudo' => $conteudo,
                'categoria_slug' => $categoriaSlug,
                'tempo_leitura' => $tempoLeitura,
                'status' => $status,
                'palavras_chave' => $palavrasChave,
                'imagem_capa' => $imagemCapa ?: '/assets/artigos/pagou-pelo-tratamento-reembolso.webp',
                'updated_at' => date('c')
            ];

            $localDrafts = carregar_rascunhos_locais($draftsLocalFile);
            $isLocalDraftId = (strpos($postId, 'draft-') === 0 || strpos($postId, 'local-') === 0);

            if (!empty($postId) && !$isLocalDraftId) {
                // Atualizar registro existente no Supabase
                $res = supabase_patch('blog_posts', ['id' => 'eq.' . $postId], $postData);
                if ($res === null && !empty($postData['palavras_chave'])) {
                    unset($postData['palavras_chave']);
                    $res = supabase_patch('blog_posts', ['id' => 'eq.' . $postId], $postData);
                }

                if ($status === 'rascunho') {
                    // Sincroniza também na lista local de rascunhos para garantia mesmo sob RLS restrito
                    $savedRecord = array_merge(['id' => $postId, 'published_at' => date('c')], $postData, ['palavras_chave' => $palavrasChave]);
                    $found = false;
                    foreach ($localDrafts as &$ld) {
                        if (($ld['id'] ?? '') === $postId || ($ld['slug'] ?? '') === $slug) {
                            $ld = $savedRecord;
                            $found = true;
                            break;
                        }
                    }
                    unset($ld);
                    if (!$found) $localDrafts[] = $savedRecord;
                    salvar_rascunhos_locais($draftsLocalFile, $localDrafts);
                    $feedbackSuccess = "Artigo \"{$titulo}\" salvo como rascunho!";
                } else {
                    // Se foi publicado, remove da lista local de rascunhos caso estivesse lá
                    $localDrafts = array_filter($localDrafts, fn($d) => ($d['id'] ?? '') !== $postId && ($d['slug'] ?? '') !== $slug);
                    salvar_rascunhos_locais($draftsLocalFile, $localDrafts);
                    if ($res !== null) {
                        $feedbackSuccess = "Artigo \"{$titulo}\" atualizado e publicado com sucesso!";
                    } else {
                        $feedbackError = "Erro ao atualizar artigo no Supabase. Verifique a conexão.";
                    }
                }
            } else {
                // Novo artigo ou rascunho local sendo salvo/publicado
                $postData['published_at'] = date('c');

                if ($status === 'rascunho') {
                    // Tenta salvar no Supabase e garante persistência local em cms_drafts.json
                    $res = supabase_post('blog_posts', $postData);
                    if ($res === null && !empty($postData['palavras_chave'])) {
                        $tryData = $postData;
                        unset($tryData['palavras_chave']);
                        $res = supabase_post('blog_posts', $tryData);
                    }
                    $assignedId = (!empty($res[0]['id'])) ? $res[0]['id'] : ($postId ?: ('draft-' . time() . '-' . substr(md5($slug), 0, 6)));
                    $savedRecord = array_merge(['id' => $assignedId], $postData);

                    $found = false;
                    foreach ($localDrafts as &$ld) {
                        if (($ld['id'] ?? '') === $postId || ($ld['slug'] ?? '') === $slug) {
                            $ld = $savedRecord;
                            $found = true;
                            break;
                        }
                    }
                    unset($ld);
                    if (!$found) $localDrafts[] = $savedRecord;
                    salvar_rascunhos_locais($draftsLocalFile, $localDrafts);
                    $feedbackSuccess = "Rascunho \"{$titulo}\" salvo com sucesso!";
                } else {
                    // Publicar artigo
                    $res = supabase_post('blog_posts', $postData);
                    if ($res === null && !empty($postData['palavras_chave'])) {
                        unset($postData['palavras_chave']);
                        $res = supabase_post('blog_posts', $postData);
                    }
                    if ($res !== null) {
                        // Remove dos rascunhos locais se existia
                        $localDrafts = array_filter($localDrafts, fn($d) => ($d['id'] ?? '') !== $postId && ($d['slug'] ?? '') !== $slug);
                        salvar_rascunhos_locais($draftsLocalFile, $localDrafts);
                        $feedbackSuccess = "Artigo \"{$titulo}\" salvo e publicado com sucesso!";
                    } else {
                        $feedbackError = "Erro ao publicar artigo no Supabase. Verifique se o slug já existe.";
                    }
                }
            }
        }
    }

    // 2. EXCLUIR ARTIGO OU RASCUNHO
    if ($action === 'delete_post') {
        $delId = trim($_POST['post_id'] ?? '');
        $fromTab = trim($_POST['from_tab'] ?? 'tab-articles');
        $activeTab = in_array($fromTab, ['tab-articles', 'tab-drafts']) ? $fromTab : 'tab-articles';

        if ($delId) {
            $localDrafts = carregar_rascunhos_locais($draftsLocalFile);
            $beforeCount = count($localDrafts);
            $localDrafts = array_filter($localDrafts, fn($d) => ($d['id'] ?? '') !== $delId);
            salvar_rascunhos_locais($draftsLocalFile, $localDrafts);
            $removedLocal = (count($localDrafts) < $beforeCount);

            $res = null;
            if (strpos($delId, 'draft-') === false && strpos($delId, 'local-') === false) {
                $res = supabase_delete('blog_posts', ['id' => 'eq.' . $delId]);
            }

            if ($res !== null || $removedLocal) {
                $feedbackSuccess = ($activeTab === 'tab-drafts') ? "Rascunho excluído com sucesso." : "Artigo excluído com sucesso.";
            } else {
                $feedbackError = "Não foi possível excluir o item.";
            }
        }
    }

    // 3. SOLICITAR ALTERAÇÃO DE LOGIN (E-MAIL) COM CONFIRMAÇÃO VIA E-MAIL
    if ($action === 'request_email_change') {
        $activeTab = 'tab-settings';
        $newEmail = strtolower(trim(filter_input(INPUT_POST, 'new_email', FILTER_SANITIZE_EMAIL) ?? ''));
        $confirmEmail = strtolower(trim(filter_input(INPUT_POST, 'confirm_new_email', FILTER_SANITIZE_EMAIL) ?? ''));
        $currentPwd = trim($_POST['current_password'] ?? $_POST['current_password_email'] ?? '');

        if (empty($newEmail) || empty($confirmEmail) || empty($currentPwd)) {
            $feedbackError = 'Preencha todos os campos para solicitar a alteração de login.';
        } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $feedbackError = 'O novo endereço de e-mail informado é inválido.';
        } elseif ($newEmail !== $confirmEmail) {
            $feedbackError = 'A confirmação do novo e-mail não coincide.';
        } elseif (!validar_credenciais_admin($currentAdminEmail, $currentPwd)) {
            $feedbackError = 'A senha atual informada está incorreta.';
        } else {
            $code = (string)random_int(100000, 999999);
            $token = bin2hex(random_bytes(16));
            $host = $_SERVER['HTTP_HOST'] ?? 'lauraferreira.adv.br';
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $confirmUrl = "{$scheme}://{$host}/admin?action=confirm_change&token={$token}";

            $pendingData = [
                'type' => 'email',
                'new_email' => $newEmail,
                'target_email' => $newEmail,
                'code' => $code,
                'token' => $token,
                'requested_at' => date('c'),
                'expires_at' => time() + 900
            ];
            salvar_alteracao_pendente($pendingChangeFile, $pendingData);

            $subject = "Confirmacao de Alteracao de Login CMS - Dra. Laura Ferreira";
            $body = "Olá,\n\nFoi solicitada a alteração do e-mail de login do Painel CMS para: {$newEmail}\n\n" .
                    "Código de Confirmação: {$code}\n\n" .
                    "Ou clique no link abaixo para confirmar imediatamente:\n{$confirmUrl}\n\n" .
                    "Este código expira em 15 minutos.";
            $headers = "From: noreply@lauraferreira.adv.br\r\nContent-Type: text/plain; charset=UTF-8\r\n";

            $mailSent = @mail($newEmail, $subject, $body, $headers);
            $pendingData['mail_sent'] = (bool)$mailSent;
            salvar_alteracao_pendente($pendingChangeFile, $pendingData);

            $feedbackSuccess = "Enviamos um código de confirmação para {$newEmail}. Insira o código de 6 dígitos na caixa de confirmação abaixo para efetivar o novo login.";
        }
    }

    // 4. SOLICITAR ALTERAÇÃO DE SENHA COM CONFIRMAÇÃO VIA E-MAIL
    if ($action === 'request_password_change') {
        $activeTab = 'tab-settings';
        $currentPwd = trim($_POST['current_password'] ?? '');
        $newPwd = trim($_POST['new_password'] ?? '');
        $confirmPwd = trim($_POST['confirm_new_password'] ?? $_POST['confirm_password'] ?? '');
        $notifyEmail = strtolower(trim(filter_input(INPUT_POST, 'confirmation_email', FILTER_SANITIZE_EMAIL) ?? filter_input(INPUT_POST, 'confirm_email_recipient', FILTER_SANITIZE_EMAIL) ?? $currentAdminEmail));

        if (empty($currentPwd) || empty($newPwd) || empty($confirmPwd)) {
            $feedbackError = 'Preencha a senha atual, a nova senha e a confirmação.';
        } elseif (!validar_credenciais_admin($currentAdminEmail, $currentPwd)) {
            $feedbackError = 'A senha atual informada está incorreta.';
        } elseif (strlen($newPwd) < 6) {
            $feedbackError = 'A nova senha deve ter pelo menos 6 caracteres.';
        } elseif ($newPwd !== $confirmPwd) {
            $feedbackError = 'A confirmação da nova senha não coincide.';
        } elseif (!filter_var($notifyEmail, FILTER_VALIDATE_EMAIL)) {
            $feedbackError = 'O e-mail para recebimento da confirmação é inválido.';
        } else {
            $code = (string)random_int(100000, 999999);
            $token = bin2hex(random_bytes(16));
            $host = $_SERVER['HTTP_HOST'] ?? 'lauraferreira.adv.br';
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $confirmUrl = "{$scheme}://{$host}/admin?action=confirm_change&token={$token}";

            $pendingData = [
                'type' => 'password',
                'new_password_hash' => password_hash($newPwd, PASSWORD_DEFAULT),
                'target_email' => $notifyEmail,
                'code' => $code,
                'token' => $token,
                'requested_at' => date('c'),
                'expires_at' => time() + 900
            ];
            salvar_alteracao_pendente($pendingChangeFile, $pendingData);

            $subject = "Confirmacao de Alteracao de Senha CMS - Dra. Laura Ferreira";
            $body = "Olá,\n\nFoi solicitada a alteração da senha de acesso ao Painel CMS.\n\n" .
                    "Código de Confirmação: {$code}\n\n" .
                    "Ou clique no link abaixo para confirmar imediatamente:\n{$confirmUrl}\n\n" .
                    "Este código expira em 15 minutos.";
            $headers = "From: noreply@lauraferreira.adv.br\r\nContent-Type: text/plain; charset=UTF-8\r\n";

            $mailSent = @mail($notifyEmail, $subject, $body, $headers);
            $pendingData['mail_sent'] = (bool)$mailSent;
            salvar_alteracao_pendente($pendingChangeFile, $pendingData);

            $feedbackSuccess = "Enviamos um código de confirmação para {$notifyEmail}. Insira o código de 6 dígitos abaixo para ativar a nova senha.";
        }
    }

    // 5. CONFIRMAR ALTERAÇÃO DE LOGIN OU SENHA COM O CÓDIGO ENVIADO POR E-MAIL
    if ($action === 'confirm_credential_change') {
        $activeTab = 'tab-settings';
        $inputCode = trim($_POST['confirmation_code'] ?? '');
        $pending = carregar_alteracao_pendente($pendingChangeFile);

        if (!$pending) {
            $feedbackError = 'Nenhuma solicitação pendente encontrada ou o código expirou. Solicite novamente.';
        } elseif ($inputCode !== ($pending['code'] ?? '')) {
            $feedbackError = 'Código de confirmação incorreto. Verifique o código de 6 dígitos enviado.';
        } else {
            if ($pending['type'] === 'email') {
                if (salvar_credenciais_admin($pending['new_email'], null)) {
                    $_SESSION['laura_admin_user'] = $pending['new_email'];
                    $currentAdminEmail = $pending['new_email'];
                    $feedbackSuccess = "Login alterado e confirmado com sucesso! Novo e-mail de acesso: {$pending['new_email']}";
                } else {
                    $feedbackError = 'Erro ao salvar o novo e-mail de login.';
                }
            } elseif ($pending['type'] === 'password') {
                if (salvar_credenciais_admin(null, $pending['new_password_hash'])) {
                    $feedbackSuccess = 'Senha de acesso alterada e confirmada via e-mail com sucesso!';
                } else {
                    $feedbackError = 'Erro ao salvar a nova senha.';
                }
            }
            limpar_alteracao_pendente($pendingChangeFile);
            $adminCreds = obter_credenciais_admin();
        }
    }

    // 6. CANCELAR SOLICITAÇÃO PENDENTE DE CREDENCIAIS
    if ($action === 'cancel_credential_change') {
        $activeTab = 'tab-settings';
        limpar_alteracao_pendente($pendingChangeFile);
        $feedbackSuccess = 'Solicitação de alteração cancelada.';
    }
}

$pendingCredentialChange = carregar_alteracao_pendente($pendingChangeFile);

// ==============================================================================
// CONSULTA DE DADOS PARA A INTERFACE
// ==============================================================================
$posts = supabase_get('blog_posts', ['order' => 'published_at.desc']) ?? [];

// Se o Supabase estiver vazio ou sem conexão inicial, carrega os artigos padrão locais
if (empty($posts)) {
    $posts = [
        [
            'id' => 'local-1',
            'titulo' => 'Pagou pelo tratamento? Veja quando há direito ao reembolso!',
            'slug' => 'pagou-pelo-tratamento-reembolso',
            'subtitulo' => 'Em determinadas situações, o plano de saúde pode ser obrigado a ressarcir despesas médicas assumidas pelo próprio paciente.',
            'categoria_slug' => 'direito-dos-planos',
            'tempo_leitura' => 5,
            'status' => 'publicado',
            'palavras_chave' => 'reembolso plano de saude, despesas medicas, urgencia emergencia, ressarcimento, ans',
            'published_at' => '2026-03-01',
            'imagem_capa' => '/assets/artigos/pagou-pelo-tratamento-reembolso.webp'
        ],
        [
            'id' => 'local-2',
            'titulo' => 'Autismo e Planos de Saúde: O Que Você Precisa Saber',
            'slug' => 'autismo-e-planos-de-saude',
            'subtitulo' => 'Entenda os principais direitos das pessoas com Transtorno do Espectro Autista e como agir diante de negativas.',
            'categoria_slug' => 'terapias-tea',
            'tempo_leitura' => 4,
            'status' => 'publicado',
            'palavras_chave' => 'autismo, tea, metodo aba, fonoaudiologia, terapia ocupacional, sessoes ilimitadas',
            'published_at' => '2026-03-05',
            'imagem_capa' => '/assets/artigos/autismo-e-planos-de-saude.webp'
        ],
        [
            'id' => 'local-3',
            'titulo' => 'Reajuste de plano de saúde: quando questionar?',
            'slug' => 'reajuste-plano-de-saude-quando-questionar',
            'subtitulo' => 'Saiba quais fatores influenciam os reajustes e as regras impostas pela ANS e pelo Estatuto do Idoso.',
            'categoria_slug' => 'reajustes-consumidor',
            'tempo_leitura' => 5,
            'status' => 'publicado',
            'palavras_chave' => 'reajuste abusivo, faixa etaria, 59 anos, sinistralidade, ans, estatuto do idoso',
            'published_at' => '2026-03-08',
            'imagem_capa' => '/assets/artigos/reajuste-plano-de-saude-quando-questionar.webp'
        ],
        [
            'id' => 'local-4',
            'titulo' => 'Quando os custos do plano começam a comprometer o tratamento',
            'slug' => 'custos-plano-coparticipacao',
            'subtitulo' => 'Entenda como funcionam as coparticipações, as regras da ANS e por que cobranças excessivas têm sido questionadas.',
            'categoria_slug' => 'reajustes-consumidor',
            'tempo_leitura' => 4,
            'status' => 'publicado',
            'palavras_chave' => 'coparticipacao, custos excessivos, limites ans, terapias continuadas, direito do consumidor',
            'published_at' => '2026-03-12',
            'imagem_capa' => '/assets/artigos/custos-plano-coparticipacao.webp'
        ],
        [
            'id' => 'local-5',
            'titulo' => 'Plano de saúde negou medicamento de alto custo. O que fazer?',
            'slug' => 'medicamento-alto-custo-o-que-fazer',
            'subtitulo' => 'Saiba o que fazer quando a negativa coloca o sucesso do tratamento em risco e conheça a jurisprudência aplicável.',
            'categoria_slug' => 'medicamentos-alto-custo',
            'tempo_leitura' => 4,
            'status' => 'publicado',
            'palavras_chave' => 'medicamento alto custo, negativa de remedio, quimioterapia, imunoterapia, liminar',
            'published_at' => '2026-03-15',
            'imagem_capa' => '/assets/artigos/medicamento-alto-custo-o-que-fazer.webp'
        ],
        [
            'id' => 'local-6',
            'titulo' => 'Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?',
            'slug' => 'cirurgia-urgente-sem-especialista',
            'subtitulo' => 'Entenda seus direitos e como a Justiça determina o custeio em hospitais e médicos particulares.',
            'categoria_slug' => 'cirurgias-urgencias',
            'tempo_leitura' => 4,
            'status' => 'publicado',
            'palavras_chave' => 'cirurgia urgente, especialista credenciado, hospital particular, liminar cirurgica, opme',
            'published_at' => '2026-03-18',
            'imagem_capa' => '/assets/artigos/cirurgia-urgente-sem-especialista.webp'
        ]
    ];
}

// Mescla rascunhos locais sincronizados e separa Publicados vs Rascunhos
$localDraftsList = carregar_rascunhos_locais($draftsLocalFile);
$localDraftSlugs = [];
foreach ($localDraftsList as $ld) {
    $localDraftSlugs[$ld['slug'] ?? ''] = $ld;
    $localDraftSlugs[$ld['id'] ?? ''] = $ld;
}

$publishedPosts = [];
$draftPosts = [];
$seenDraftKeys = [];

foreach ($posts as $p) {
    $pId = $p['id'] ?? '';
    $pSlug = $p['slug'] ?? '';
    // Se este post foi salvo como rascunho localmente, prevalece o status rascunho atualizado
    if (isset($localDraftSlugs[$pId]) || isset($localDraftSlugs[$pSlug])) {
        $merged = array_merge($p, $localDraftSlugs[$pId] ?? $localDraftSlugs[$pSlug]);
        $merged['status'] = 'rascunho';
        $draftPosts[] = $merged;
        $seenDraftKeys[$pId] = true;
        $seenDraftKeys[$pSlug] = true;
    } elseif (($p['status'] ?? 'publicado') === 'rascunho') {
        $draftPosts[] = $p;
        $seenDraftKeys[$pId] = true;
        $seenDraftKeys[$pSlug] = true;
    } else {
        $publishedPosts[] = $p;
    }
}

foreach ($localDraftsList as $ld) {
    $ldId = $ld['id'] ?? '';
    $ldSlug = $ld['slug'] ?? '';
    if (empty($seenDraftKeys[$ldId]) && empty($seenDraftKeys[$ldSlug])) {
        $ld['status'] = 'rascunho';
        $draftPosts[] = $ld;
    }
}

// Categorias padrão
$categorias = [
    'direito-dos-planos' => 'Direito dos Planos',
    'medicamentos-alto-custo' => 'Medicamentos de Alto Custo',
    'terapias-tea' => 'Terapias & TEA',
    'cirurgias-urgencias' => 'Cirurgias & Urgências',
    'reajustes-consumidor' => 'Reajustes & Consumidor'
];

// Carregar Leads recebidos
$leadsList = [];
$leadFiles = glob(__DIR__ . '/data/leads_*.json');
if ($leadFiles) {
    rsort($leadFiles);
    foreach ($leadFiles as $file) {
        $content = @file_get_contents($file);
        if ($content) {
            $parsed = json_decode($content, true);
            if (is_array($parsed)) {
                $leadsList = array_merge($leadsList, $parsed);
            }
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
    <title>Painel CMS • Dra. Laura Ferreira</title>
    <link rel="icon" href="/assets/logo_1.png" type="image/png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Quill.js Editor WYSIWYG -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
    <link rel="stylesheet" href="/css/variables.css">
    
    <style>
        :root {
            --cms-bg: #0E1620;
            --cms-card: #182434;
            --cms-card-hover: #1E2D40;
            --cms-border: rgba(181, 161, 136, 0.28);
            --cms-gold: #B5A188;
            --cms-gold-light: #CDBEA7;
            --cms-text: #F6F5F0;
            --cms-muted: #94A3B8;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--cms-bg);
            color: var(--cms-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar Header */
        .admin-header {
            background: rgba(24, 36, 52, 0.95);
            border-bottom: 1px solid var(--cms-border);
            padding: 0.85rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(12px);
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .header-logo {
            height: 42px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .header-title-box h1 {
            font-family: 'Playfair Display', serif;
            font-optical-sizing: auto;
            text-transform: uppercase;
            font-size: 1.05rem;
            margin: 0;
            letter-spacing: 0.05em;
            color: #F6F5F0;
        }

        .header-title-box span {
            font-size: 0.72rem;
            color: var(--cms-gold);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .tenant-pill {
            background: rgba(181, 161, 136, 0.15);
            border: 1px solid var(--cms-border);
            color: var(--cms-gold);
            font-size: 0.75rem;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .tenant-pill::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10B981;
        }

        .btn-view-site {
            color: var(--cms-gold);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.45rem 0.9rem;
            border: 1px solid var(--cms-border);
            border-radius: 6px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-view-site:hover {
            background: rgba(181, 161, 136, 0.15);
            color: #F6F5F0;
        }

        .btn-logout {
            color: #FCA5A5;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.45rem 0.9rem;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.3);
            color: #FFF;
        }

        /* Container & Tabs */
        .admin-main {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            box-sizing: border-box;
        }

        .nav-tabs {
            display: flex;
            gap: 0.75rem;
            border-bottom: 1px solid var(--cms-border);
            margin-bottom: 2rem;
            overflow-x: auto;
        }

        .tab-btn {
            background: none;
            border: none;
            color: var(--cms-muted);
            padding: 0.85rem 1.25rem;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: inherit;
        }

        .tab-btn:hover {
            color: #F6F5F0;
        }

        .tab-btn.active {
            color: var(--cms-gold);
            border-bottom-color: var(--cms-gold);
        }

        .tab-badge {
            background: rgba(181, 161, 136, 0.2);
            color: var(--cms-gold);
            font-size: 0.75rem;
            padding: 2px 7px;
            border-radius: 9999px;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #A7F3D0;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #FECACA;
        }

        /* Tab Content */
        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Articles Grid */
        .articles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .articles-header h2 {
            font-size: 1.35rem;
            margin: 0;
            color: #F6F5F0;
        }

        .btn-new-article {
            background: linear-gradient(135deg, #B5A188 0%, #9E8B73 100%);
            color: #182434;
            border: none;
            padding: 0.75rem 1.4rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .btn-new-article:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(181, 161, 136, 0.35);
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.5rem;
        }

        .post-card {
            background: var(--cms-card);
            border: 1px solid var(--cms-border);
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, border-color 0.2s;
        }

        .post-card:hover {
            transform: translateY(-3px);
            border-color: var(--cms-gold);
        }

        .post-card-thumb {
            width: 100%;
            height: 160px;
            background: #111B27;
            position: relative;
            overflow: hidden;
        }

        .post-card-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .post-badge-status {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .badge-published {
            background: rgba(16, 185, 129, 0.85);
            color: #FFF;
        }

        .badge-draft {
            background: rgba(245, 158, 11, 0.85);
            color: #FFF;
        }

        .post-card-body {
            padding: 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .post-card-category {
            font-size: 0.75rem;
            color: var(--cms-gold);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.4rem;
        }

        .post-card-title {
            font-size: 1.05rem;
            margin: 0 0 0.5rem;
            color: #F6F5F0;
            line-height: 1.4;
        }

        .post-card-excerpt {
            font-size: 0.85rem;
            color: var(--cms-muted);
            line-height: 1.5;
            margin-bottom: 1.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .post-card-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 0.85rem;
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .post-card-date {
            font-size: 0.78rem;
            color: #64748B;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .post-card-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: nowrap;
        }

        .post-card-actions form {
            display: inline-flex;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            height: 32px;
            padding: 0 0.65rem;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            font-family: inherit;
            line-height: 1;
            box-sizing: border-box;
            white-space: nowrap;
            margin: 0;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #CBD5E1;
        }

        .btn-action svg {
            flex-shrink: 0;
            display: block;
        }

        .btn-action:hover {
            background: rgba(181, 161, 136, 0.25);
            color: #F6F5F0;
            border-color: var(--cms-gold);
            transform: translateY(-1px);
        }

        .btn-action-delete {
            color: #F87171;
            border-color: rgba(239, 68, 68, 0.25);
            background: rgba(239, 68, 68, 0.08);
        }

        .btn-action-delete:hover {
            background: #EF4444;
            color: #FFFFFF;
            border-color: #EF4444;
        }

        /* Form Styles */
        .form-card {
            background: var(--cms-card);
            border: 1px solid var(--cms-border);
            border-radius: 14px;
            padding: 2.25rem;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #E2E8F0;
            margin-bottom: 0.45rem;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            background: #111A26;
            border: 1px solid rgba(181, 161, 136, 0.3);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: #F6F5F0;
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--cms-gold);
            box-shadow: 0 0 0 3px rgba(181, 161, 136, 0.2);
        }

        .editor-container {
            background: #111A26;
            border-radius: 8px;
            border: 1px solid rgba(181, 161, 136, 0.3);
            height: auto;
            overflow: visible;
        }

        .ql-toolbar.ql-snow {
            background: #1A2636;
            border-color: rgba(181, 161, 136, 0.3);
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .ql-container.ql-snow {
            background: #111A26;
            border-color: rgba(181, 161, 136, 0.3);
            color: #F6F5F0;
            font-size: 1.05rem;
            line-height: 1.75;
            height: auto;
            min-height: 500px;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .ql-editor {
            height: auto;
            min-height: 500px;
            overflow-y: visible !important;
            padding: 1.5rem 1.75rem;
            font-size: 1.05rem;
            line-height: 1.75;
        }

        /* Em telas maiores, aumenta em 200% a altura mínima da caixa de texto (840px) e estica automaticamente com mais linhas */
        @media (min-width: 992px) {
            .ql-container.ql-snow {
                min-height: 840px;
            }
            .ql-editor {
                min-height: 840px;
            }
        }

        .ql-snow .ql-stroke {
            stroke: #CBD5E1;
        }

        .ql-snow .ql-fill {
            fill: #CBD5E1;
        }

        .ql-snow .ql-picker {
            color: #CBD5E1;
        }

        .btn-save-post {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #B5A188 0%, #9E8B73 100%);
            color: #182434;
            border: 1px solid rgba(158, 139, 115, 0.4);
            height: 46px;
            padding: 0 1.5rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-sizing: border-box;
            white-space: nowrap;
        }

        .btn-preview-post {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: rgba(181, 161, 136, 0.15);
            color: #F6F5F0;
            border: 1px solid rgba(181, 161, 136, 0.45);
            height: 46px;
            padding: 0 1.35rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s;
            box-sizing: border-box;
            white-space: nowrap;
        }

        .btn-preview-post:hover {
            background: rgba(181, 161, 136, 0.3);
            border-color: var(--cms-gold);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(181, 161, 136, 0.25);
        }

        /* Modal de Prévia do Artigo (Estilo noticias_bairro) */
        .cms-preview-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .cms-preview-modal.active {
            display: flex;
        }

        .cms-preview-overlay {
            position: fixed;
            inset: 0;
            background: rgba(10, 15, 23, 0.85);
            backdrop-filter: blur(8px);
        }

        .cms-preview-dialog {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 900px;
            max-height: 90vh;
            background: #111A26;
            border: 1px solid rgba(181, 161, 136, 0.4);
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6);
            overflow: hidden;
            animation: modalPop 0.25s ease-out;
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .cms-preview-header {
            padding: 1rem 1.5rem;
            background: #182434;
            border-bottom: 1px solid rgba(181, 161, 136, 0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cms-preview-tagline {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #CBD5E1;
            font-size: 0.85rem;
        }

        .preview-badge-status {
            background: rgba(181, 161, 136, 0.25);
            color: var(--cms-gold);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: 1px solid rgba(181, 161, 136, 0.4);
        }

        .cms-preview-close {
            background: transparent;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            padding: 0.4rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .cms-preview-close:hover {
            color: #F6F5F0;
            background: rgba(255, 255, 255, 0.1);
        }

        .cms-preview-body {
            padding: 1.5rem;
            overflow-y: auto;
            flex: 1;
        }

        .cms-preview-footer {
            padding: 0.85rem 1.5rem;
            background: #182434;
            border-top: 1px solid rgba(181, 161, 136, 0.2);
            display: flex;
            justify-content: flex-end;
        }

        .btn-save-post:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(181, 161, 136, 0.4);
        }

        /* Leads Table */
        .leads-table-wrapper {
            background: var(--cms-card);
            border: 1px solid var(--cms-border);
            border-radius: 12px;
            overflow-x: auto;
        }

        .leads-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.88rem;
        }

        .leads-table th {
            background: rgba(0, 0, 0, 0.2);
            padding: 1rem 1.25rem;
            color: var(--cms-gold);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.78rem;
            border-bottom: 1px solid var(--cms-border);
        }

        .leads-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            color: #E2E8F0;
        }

        .leads-table tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        /* Botão Alternador de Modo Claro / Escuro */
        .btn-theme-toggle {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(181, 161, 136, 0.14);
            border: 1px solid rgba(181, 161, 136, 0.38);
            color: #F6F5F0;
            padding: 0.5rem 0.9rem;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }

        .btn-theme-toggle:hover {
            background: var(--cms-gold);
            color: #182434;
        }

        /* Botão Salvar como Rascunho */
        .btn-save-draft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: rgba(245, 158, 11, 0.14);
            color: #FCD34D;
            font-weight: 600;
            font-size: 0.9rem;
            font-family: inherit;
            height: 46px;
            padding: 0 1.35rem;
            border: 1px solid rgba(245, 158, 11, 0.45);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.25s;
            box-sizing: border-box;
            white-space: nowrap;
        }

        .btn-save-draft:hover {
            background: #F59E0B;
            color: #182434;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.25);
        }

        /* Botão Cancelar do Editor */
        .btn-cancel-post {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background: rgba(255, 255, 255, 0.06);
            color: #CBD5E1;
            font-weight: 600;
            font-size: 0.9rem;
            font-family: inherit;
            height: 46px;
            padding: 0 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            box-sizing: border-box;
            white-space: nowrap;
        }

        .btn-cancel-post:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        .editor-actions-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--cms-border);
        }

        .editor-actions-bar button {
            margin: 0 !important;
            vertical-align: middle;
        }

        /* ==========================================================================
           MODO CLARO DO ADMIN-MAIN (.admin-main.light-mode)
           ========================================================================== */
        body.cms-light-mode {
            background-color: #F6F5F0;
        }

        .admin-main.light-mode {
            background-color: #F6F5F0;
            color: #182434;
            border-radius: 16px;
            padding: 2rem;
            margin-top: 1.25rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 10px 35px rgba(24, 36, 52, 0.06);
            border: 1px solid rgba(24, 36, 52, 0.08);
        }

        .admin-main.light-mode .nav-tabs {
            border-bottom-color: rgba(24, 36, 52, 0.12);
        }

        .admin-main.light-mode .tab-btn {
            color: #475569;
        }

        .admin-main.light-mode .tab-btn:hover {
            color: #182434;
            background: rgba(24, 36, 52, 0.05);
        }

        .admin-main.light-mode .tab-btn.active {
            color: #182434;
            border-bottom-color: #9A8468;
            background: rgba(181, 161, 136, 0.18);
        }

        .admin-main.light-mode .tab-badge {
            background: rgba(24, 36, 52, 0.1);
            color: #182434;
        }

        .admin-main.light-mode .articles-header h2,
        .admin-main.light-mode #formTitleText,
        .admin-main.light-mode .settings-card h3 {
            color: #182434 !important;
        }

        .admin-main.light-mode .post-card,
        .admin-main.light-mode .form-card,
        .admin-main.light-mode .leads-table-wrapper,
        .admin-main.light-mode .settings-card {
            background: #FFFFFF;
            border-color: rgba(24, 36, 52, 0.12);
            box-shadow: 0 6px 20px rgba(24, 36, 52, 0.05);
        }

        .admin-main.light-mode .post-card:hover {
            border-color: #9A8468;
            box-shadow: 0 12px 28px rgba(24, 36, 52, 0.1);
        }

        .admin-main.light-mode .post-card-title {
            color: #182434;
        }

        .admin-main.light-mode .post-card-category {
            color: #8C765A;
        }

        .admin-main.light-mode .post-card-excerpt,
        .admin-main.light-mode .post-card-date {
            color: #475569;
        }

        .admin-main.light-mode .post-card-footer {
            border-top-color: rgba(24, 36, 52, 0.08);
        }

        .admin-main.light-mode .btn-action {
            background: #F1F5F9;
            border-color: #CBD5E1;
            color: #182434;
        }

        .admin-main.light-mode .btn-action:hover {
            background: #182434;
            color: #FFFFFF;
            border-color: #182434;
        }

        .admin-main.light-mode .btn-action-delete {
            color: #DC2626;
            border-color: rgba(220, 38, 38, 0.3);
            background: rgba(220, 38, 38, 0.06);
        }

        .admin-main.light-mode .btn-action-delete:hover {
            background: #DC2626;
            color: #FFFFFF;
        }

        .admin-main.light-mode .form-label {
            color: #182434;
        }

        .admin-main.light-mode .form-input,
        .admin-main.light-mode .form-select,
        .admin-main.light-mode .form-textarea {
            background: #F8FAFC;
            border-color: #CBD5E1;
            color: #182434;
        }

        .admin-main.light-mode .form-input:focus,
        .admin-main.light-mode .form-select:focus,
        .admin-main.light-mode .form-textarea:focus {
            background: #FFFFFF;
            border-color: #9A8468;
            box-shadow: 0 0 0 3px rgba(181, 161, 136, 0.2);
        }

        .admin-main.light-mode .editor-container {
            background: #FFFFFF;
            border-color: #CBD5E1;
        }

        .admin-main.light-mode .ql-toolbar.ql-snow {
            background: #F1F5F9;
            border-bottom-color: #CBD5E1 !important;
        }

        .admin-main.light-mode .ql-snow .ql-stroke {
            stroke: #182434;
        }

        .admin-main.light-mode .ql-snow .ql-fill {
            fill: #182434;
        }

        .admin-main.light-mode .ql-snow .ql-picker {
            color: #182434;
        }

        .admin-main.light-mode .ql-snow .ql-picker-options {
            background-color: #FFFFFF;
            border-color: #CBD5E1;
        }

        .admin-main.light-mode .ql-editor {
            color: #182434;
        }

        .admin-main.light-mode .ql-editor.ql-blank::before {
            color: #64748B;
        }

        .admin-main.light-mode .editor-actions-bar {
            border-top-color: rgba(24, 36, 52, 0.12);
        }

        .admin-main.light-mode .btn-save-draft {
            background: rgba(217, 119, 6, 0.12);
            color: #B45309;
            border-color: rgba(217, 119, 6, 0.45);
        }

        .admin-main.light-mode .btn-save-draft:hover {
            background: #D97706;
            color: #FFFFFF;
        }

        .admin-main.light-mode .btn-preview-post {
            background: #F1F5F9;
            color: #182434;
            border-color: #CBD5E1;
        }

        .admin-main.light-mode .btn-preview-post:hover {
            background: #182434;
            color: #FFFFFF;
            border-color: #182434;
        }

        .admin-main.light-mode .btn-cancel-post {
            background: #F8FAFC;
            color: #475569;
            border-color: #CBD5E1;
        }

        .admin-main.light-mode .btn-cancel-post:hover {
            background: #E2E8F0;
            color: #0F172A;
            border-color: #94A3B8;
        }

        .admin-main.light-mode .leads-table th {
            background: #F1F5F9;
            color: #182434;
            border-bottom-color: #CBD5E1;
        }

        .admin-main.light-mode .leads-table td {
            color: #334155;
            border-bottom-color: #E2E8F0;
        }

        .admin-main.light-mode .leads-table tr:hover {
            background: #F8FAFC;
        }

        .admin-main.light-mode .alert-success {
            background: rgba(16, 185, 129, 0.12);
            border-color: rgba(16, 185, 129, 0.35);
            color: #065F46;
        }

        .admin-main.light-mode .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.35);
            color: #991B1B;
        }

        /* Estilos da Aba de Configurações */
        .settings-card {
            background: var(--cms-card);
            border: 1px solid var(--cms-border);
            border-radius: 14px;
            padding: 1.85rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .settings-pending-box {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.45);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .admin-main.light-mode .settings-pending-box {
            background: #FFFBEB;
            border-color: #F59E0B;
            color: #78350F;
        }

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
            .admin-header {
                padding: 0.75rem 1rem;
            }
            .header-title-box span {
                display: none;
            }
        }
    </style>
</head>
<body class="cms-light-mode">

    <!-- Header Topbar -->
    <header class="admin-header">
        <div class="header-brand">
            <img src="/assets/logo_3.png" alt="Dra. Laura Ferreira" class="header-logo">
            <div class="header-title-box">
                <h1>Painel CMS do Blog</h1>
                <span>Advocacia em Direito da Saúde</span>
            </div>
        </div>

        <div class="header-actions">
            <button type="button" class="btn-theme-toggle" id="btnThemeToggle" onclick="alternarModoTema()" title="Alternar entre Modo Claro e Modo Escuro">
                <svg id="iconThemeSun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                <span id="labelThemeToggle">Modo Escuro</span>
            </button>
            <a href="/artigos" target="_blank" class="btn-view-site">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                <span>Ver Blog</span>
            </a>
            <a href="/admin?action=logout" class="btn-logout">Sair</a>
        </div>
    </header>

    <!-- Main Container -->
    <main class="admin-main light-mode" id="adminMain">

        <?php if (!empty($feedbackSuccess)): ?>
            <div class="alert alert-success">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span><?= htmlspecialchars($feedbackSuccess) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($feedbackError)): ?>
            <div class="alert alert-error">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span><?= htmlspecialchars($feedbackError) ?></span>
            </div>
        <?php endif; ?>

        <!-- Abas de Navegação -->
        <div class="nav-tabs">
            <button type="button" class="tab-btn <?= $activeTab === 'tab-articles' ? 'active' : '' ?>" data-tab="tab-articles" id="btnTabArticles">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Artigos Publicados</span>
                <span class="tab-badge"><?= count($publishedPosts) ?></span>
            </button>

            <button type="button" class="tab-btn <?= $activeTab === 'tab-drafts' ? 'active' : '' ?>" data-tab="tab-drafts" id="btnTabDrafts">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span>Rascunhos</span>
                <span class="tab-badge"><?= count($draftPosts) ?></span>
            </button>

            <button type="button" class="tab-btn <?= $activeTab === 'tab-editor' ? 'active' : '' ?>" data-tab="tab-editor" id="btnTabEditor">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="16 3 21 8 8 21 3 21 3 16 16 3"/></svg>
                <span id="editorTabTitle">Novo Artigo</span>
            </button>

            <button type="button" class="tab-btn <?= $activeTab === 'tab-leads' ? 'active' : '' ?>" data-tab="tab-leads" id="btnTabLeads">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Leads & Contatos</span>
                <span class="tab-badge"><?= count($leadsList) ?></span>
            </button>

            <button type="button" class="tab-btn <?= $activeTab === 'tab-settings' ? 'active' : '' ?>" data-tab="tab-settings" id="btnTabSettings">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <span>Configurações</span>
            </button>
        </div>

        <!-- ABA 1: LISTAGEM DE ARTIGOS PUBLICADOS -->
        <div class="tab-pane <?= $activeTab === 'tab-articles' ? 'active' : '' ?>" id="tab-articles">
            <div class="articles-header">
                <div>
                    <h2>Artigos Publicados</h2>
                    <p style="color: var(--cms-muted); font-size: 0.9rem; margin: 0.35rem 0 0;">
                        Artigos visíveis publicamente no blog e sincronizados por tenant.
                    </p>
                </div>
                <button type="button" class="btn-new-article" onclick="abrirNovoArtigo()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Criar Novo Artigo</span>
                </button>
            </div>

            <div class="posts-grid">
                <?php foreach ($publishedPosts as $p): ?>
                    <div class="post-card">
                        <div class="post-card-thumb">
                            <img src="<?= htmlspecialchars($p['imagem_capa'] ?? '/assets/artigos/pagou-pelo-tratamento-reembolso.webp') ?>" alt="<?= htmlspecialchars($p['titulo']) ?>">
                            <span class="post-badge-status badge-published">Publicado</span>
                        </div>
                        <div class="post-card-body">
                            <h3 class="post-card-title"><?= htmlspecialchars($p['titulo']) ?></h3>
                            <p class="post-card-excerpt"><?= htmlspecialchars($p['subtitulo'] ?? '') ?></p>

                            <?php if (!empty($p['palavras_chave'])): ?>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; margin-bottom: 0.85rem;">
                                    <?php foreach (array_slice(array_map('trim', explode(',', $p['palavras_chave'])), 0, 3) as $kw): ?>
                                        <span style="font-size: 0.68rem; background: rgba(181, 161, 136, 0.15); color: #8C765A; padding: 0.15rem 0.45rem; border-radius: 4px; border: 1px solid rgba(181, 161, 136, 0.3);">#<?= htmlspecialchars($kw) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-card-footer">
                                <span class="post-card-date">
                                    ⏱ <?= intval($p['tempo_leitura'] ?? 5) ?> min de leitura
                                </span>
                                <div class="post-card-actions">
                                    <button type="button" class="btn-action" onclick='editarArtigo(<?= json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' title="Editar artigo">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                        <span>Editar</span>
                                    </button>
                                    <button type="button" class="btn-action" onclick='abrirPreviewArtigo(<?= json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' title="Visualizar prévia no modal">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <span>Prévia</span>
                                    </button>
                                    <a href="/artigos/<?= urlencode($p['slug']) ?>" target="_blank" class="btn-action" title="Ver artigo no site">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                        <span>Ver</span>
                                    </a>
                                    
                                    <?php if (!empty($p['id']) && strpos($p['id'], 'local-') === false): ?>
                                        <form method="POST" action="/admin" onsubmit="return confirm('Deseja realmente excluir este artigo?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                            <input type="hidden" name="action" value="delete_post">
                                            <input type="hidden" name="from_tab" value="tab-articles">
                                            <input type="hidden" name="post_id" value="<?= htmlspecialchars($p['id']) ?>">
                                            <button type="submit" class="btn-action btn-action-delete" title="Excluir artigo">
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                <span>Excluir</span>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ABA 2: RASCUNHOS (AO LADO DE ARTIGOS PUBLICADOS) -->
        <div class="tab-pane <?= $activeTab === 'tab-drafts' ? 'active' : '' ?>" id="tab-drafts">
            <div class="articles-header">
                <div>
                    <h2>Artigos Salvos como Rascunho</h2>
                    <p style="color: var(--cms-muted); font-size: 0.9rem; margin: 0.35rem 0 0;">
                        Estes artigos estão ocultos do público e podem ser revisados antes da publicação definitiva.
                    </p>
                </div>
                <button type="button" class="btn-new-article" onclick="abrirNovoArtigo()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Criar Novo Artigo</span>
                </button>
            </div>

            <?php if (empty($draftPosts)): ?>
                <div class="form-card" style="text-align: center; padding: 3.25rem 2rem;">
                    <p style="color: var(--cms-muted); font-size: 1rem; margin: 0 0 1.25rem;">
                        Nenhum rascunho salvo no momento. Ao escrever um artigo no editor, clique em <strong>"Salvar como Rascunho"</strong> para guardá-lo aqui.
                    </p>
                    <button type="button" class="btn-new-article" onclick="abrirNovoArtigo()">
                        <span>Escrever Artigo Agora</span>
                    </button>
                </div>
            <?php else: ?>
                <div class="posts-grid">
                    <?php foreach ($draftPosts as $p): ?>
                        <div class="post-card">
                            <div class="post-card-thumb">
                                <img src="<?= htmlspecialchars($p['imagem_capa'] ?? '/assets/artigos/pagou-pelo-tratamento-reembolso.webp') ?>" alt="<?= htmlspecialchars($p['titulo']) ?>">
                                <span class="post-badge-status badge-draft">Rascunho</span>
                            </div>
                            <div class="post-card-body">
                                <h3 class="post-card-title"><?= htmlspecialchars($p['titulo']) ?></h3>
                                <p class="post-card-excerpt"><?= htmlspecialchars($p['subtitulo'] ?? '') ?></p>

                                <?php if (!empty($p['palavras_chave'])): ?>
                                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; margin-bottom: 0.85rem;">
                                        <?php foreach (array_slice(array_map('trim', explode(',', $p['palavras_chave'])), 0, 3) as $kw): ?>
                                            <span style="font-size: 0.68rem; background: rgba(181, 161, 136, 0.15); color: #8C765A; padding: 0.15rem 0.45rem; border-radius: 4px; border: 1px solid rgba(181, 161, 136, 0.3);">#<?= htmlspecialchars($kw) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="post-card-footer">
                                    <span class="post-card-date">
                                        ⏱ <?= intval($p['tempo_leitura'] ?? 5) ?> min de leitura
                                    </span>
                                    <div class="post-card-actions">
                                        <button type="button" class="btn-action" onclick='editarArtigo(<?= json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' title="Editar rascunho">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            <span>Editar</span>
                                        </button>
                                        <button type="button" class="btn-action" onclick='abrirPreviewArtigo(<?= json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' title="Visualizar prévia no modal">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            <span>Prévia</span>
                                        </button>
                                        
                                        <?php if (!empty($p['id'])): ?>
                                            <form method="POST" action="/admin" onsubmit="return confirm('Deseja realmente excluir este rascunho?');">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                                                <input type="hidden" name="action" value="delete_post">
                                                <input type="hidden" name="from_tab" value="tab-drafts">
                                                <input type="hidden" name="post_id" value="<?= htmlspecialchars($p['id']) ?>">
                                                <button type="submit" class="btn-action btn-action-delete" title="Excluir rascunho">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                    <span>Excluir</span>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ABA 3: FORMULÁRIO DE NOVO / EDITAR ARTIGO -->
        <div class="tab-pane <?= $activeTab === 'tab-editor' ? 'active' : '' ?>" id="tab-editor">
            <div class="form-card">
                <h2 id="formTitleText" style="font-size: 1.35rem; margin: 0 0 1.5rem; color: #F6F5F0;">Publicar Novo Artigo</h2>

                <form method="POST" action="/admin" enctype="multipart/form-data" id="articleForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="save_post">
                    <input type="hidden" name="post_id" id="fieldPostId" value="">
                    <!-- Slug da URL gerado automaticamente (oculto para evitar confusões) -->
                    <input type="hidden" id="fieldSlug" name="slug" value="">
                    <!-- Status controlado diretamente pelos botões de ação ao final do editor -->
                    <input type="hidden" id="fieldStatus" name="status" value="publicado">

                    <div class="form-group">
                        <label for="fieldTitulo" class="form-label">Título do Artigo *</label>
                        <input type="text" id="fieldTitulo" name="titulo" class="form-input" placeholder="Ex: Negativa de Cirurgia: Como Obter Liminar na Justiça" required>
                    </div>

                    <div class="form-group">
                        <label for="fieldTempo" class="form-label">
                            Tempo de Leitura
                            <span id="charCountNotice" style="font-size: 0.78rem; font-weight: normal; color: var(--cms-gold); margin-left: 0.4rem;">(calculado automaticamente)</span>
                        </label>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="number" id="fieldTempo" name="tempo_leitura" class="form-input" min="1" max="60" value="5" readonly style="font-weight: 700; width: 120px;">
                            <span style="color: var(--cms-muted); font-size: 0.9rem;">minuto(s)</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fieldSubtitulo" class="form-label">Subtítulo / Resumo Explicativo (para SEO e cards)</label>
                        <textarea id="fieldSubtitulo" name="subtitulo" class="form-textarea" rows="2" placeholder="Resuma em poucas linhas os principais direitos e orientações abordados..."></textarea>
                    </div>

                    <div class="form-group">
                        <label for="fieldPalavrasChave" class="form-label">
                            Palavras-chave / Tags de Recomendação (separadas por vírgula)
                            <span style="display:block; font-size: 0.78rem; color: var(--cms-muted); margin-top: 3px;">
                                O blog recomenda matérias aos leitores com base nas palavras-chave em comum.
                            </span>
                        </label>
                        <input type="text" id="fieldPalavrasChave" name="palavras_chave" class="form-input" placeholder="ex: negativa de cirurgia, liminar, urgencia, reembolso, plano de saude">
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="fieldCapaUpload" class="form-label">Upload de Nova Imagem de Capa</label>
                            <input type="file" id="fieldCapaUpload" name="capa_upload" class="form-input" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label for="fieldImagemCapa" class="form-label">Ou URL de Imagem de Capa Existente</label>
                            <input type="text" id="fieldImagemCapa" name="imagem_capa" class="form-input" placeholder="/assets/artigos/pagou-pelo-tratamento-reembolso.webp">
                        </div>
                    </div>

                    <!-- Editor Visual de Conteúdo -->
                    <div class="form-group">
                        <label class="form-label">Conteúdo Completo do Artigo *</label>
                        <div class="editor-container">
                            <div id="quillEditor"></div>
                        </div>
                        <input type="hidden" name="conteudo" id="fieldConteudo">
                    </div>

                    <div class="editor-actions-bar">
                        <button type="submit" class="btn-save-post" id="btnSubmitPost" onclick="definirStatusEnvio('publicado')">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <span id="btnSubmitPostText">Salvar Artigo e Publicar</span>
                        </button>
                        <button type="submit" class="btn-save-draft" id="btnSubmitDraft" onclick="definirStatusEnvio('rascunho')">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            <span>Salvar como Rascunho</span>
                        </button>
                        <button type="button" class="btn-preview-post" onclick="abrirPreviewArtigo()">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>Visualizar Prévia</span>
                        </button>
                        <button type="button" class="btn-cancel-post" onclick="abrirNovoArtigo()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            <span>Cancelar</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ABA 4: LEADS & CONTATOS -->
        <div class="tab-pane <?= $activeTab === 'tab-leads' ? 'active' : '' ?>" id="tab-leads">
            <div class="articles-header">
                <div>
                    <h2>Contatos e Triagens Recebidas</h2>
                    <p style="color: var(--cms-muted); font-size: 0.9rem; margin: 0.35rem 0 0;">
                        Registros gerados pelo formulário de contato e triagem rápida no site.
                    </p>
                </div>
            </div>

            <?php if (empty($leadsList)): ?>
                <div style="background: var(--cms-card); border: 1px dashed var(--cms-border); border-radius: 12px; padding: 3rem; text-align: center; color: var(--cms-muted);">
                    Nenhum contato registrado até o momento. Os contatos enviados pelo formulário aparecerão aqui automaticamente.
                </div>
            <?php else: ?>
                <div class="leads-table-wrapper">
                    <table class="leads-table">
                        <thead>
                            <tr>
                                <th>Data/Hora</th>
                                <th>Nome</th>
                                <th>WhatsApp</th>
                                <th>E-mail</th>
                                <th>Assunto / Demanda</th>
                                <th>Mensagem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($leadsList as $lead): ?>
                                <tr>
                                    <td style="white-space: nowrap; color: var(--cms-gold);"><?= htmlspecialchars($lead['timestamp'] ?? '-') ?></td>
                                    <td><strong><?= htmlspecialchars($lead['name'] ?? '-') ?></strong></td>
                                    <td>
                                        <?php if (!empty($lead['phone'])): ?>
                                            <a href="https://wa.me/55<?= preg_replace('/\D/', '', $lead['phone']) ?>" target="_blank" style="color: #10B981; font-weight: 600; text-decoration: none;">
                                                <?= htmlspecialchars($lead['phone']) ?>
                                            </a>
                                        <?php else: ?>-<?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($lead['email'] ?: '-') ?></td>
                                    <td><span style="color: var(--cms-gold); font-weight: 600;"><?= htmlspecialchars($lead['subject'] ?? 'Contato Geral') ?></span></td>
                                    <td style="max-width: 320px;"><?= nl2br(htmlspecialchars($lead['message'] ?? '')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- ABA 5: CONFIGURAÇÕES (ALTERAÇÃO DE LOGIN E SENHA COM CONFIRMAÇÃO VIA E-MAIL) -->
        <div class="tab-pane <?= $activeTab === 'tab-settings' ? 'active' : '' ?>" id="tab-settings">
            <div class="articles-header">
                <div>
                    <h2>Configurações de Segurança e Acesso</h2>
                    <p style="color: var(--cms-muted); font-size: 0.9rem; margin: 0.35rem 0 0;">
                        Altere seu e-mail de login ou sua senha de acesso ao CMS. Por segurança, toda alteração exige confirmação via e-mail.
                    </p>
                </div>
                <div style="background: rgba(181, 161, 136, 0.15); border: 1px solid rgba(181, 161, 136, 0.4); padding: 0.55rem 1rem; border-radius: 8px; font-size: 0.85rem;">
                    Login atual: <strong><?= htmlspecialchars($currentAdminEmail) ?></strong>
                </div>
            </div>

            <?php if ($pendingCredentialChange): ?>
                <div class="settings-pending-box">
                    <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>Confirmação por E-mail Pendente (<?= ($pendingCredentialChange['type'] ?? '') === 'email' ? 'Alteração de Login' : 'Alteração de Senha' ?>)</span>
                    </h3>
                    <p style="margin: 0 0 1rem; font-size: 0.9rem; line-height: 1.5;">
                        Enviamos um código de verificação de 6 dígitos e um link de confirmação para <strong><?= htmlspecialchars($pendingCredentialChange['target_email'] ?? '') ?></strong>.
                        Digite o código recebido abaixo para efetivar a alteração:
                    </p>

                    <?php if (empty($pendingCredentialChange['mail_sent'])): ?>
                        <div style="background: rgba(24, 36, 52, 0.08); border-left: 3px solid #D97706; padding: 0.65rem 1rem; margin-bottom: 1rem; font-size: 0.85rem; border-radius: 4px;">
                            <strong>Ambiente Local (Sem servidor SMTP configurado):</strong> Utilize o código de confirmação gerado:
                            <code style="font-size: 1rem; font-weight: 700; padding: 0.15rem 0.45rem; background: rgba(0,0,0,0.08); border-radius: 4px;"><?= htmlspecialchars($pendingCredentialChange['code'] ?? '') ?></code>
                        </div>
                    <?php endif; ?>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                        <form method="POST" action="/admin" style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <input type="hidden" name="action" value="confirm_credential_change">
                            <input type="text" name="confirmation_code" class="form-input" placeholder="Código de 6 dígitos" maxlength="6" required style="width: 190px; font-weight: 700; letter-spacing: 0.15em; text-align: center;">
                            <button type="submit" class="btn-save-post" style="padding: 0.78rem 1.4rem;">
                                Confirmar Código
                            </button>
                        </form>

                        <form method="POST" action="/admin" style="display: inline;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                            <input type="hidden" name="action" value="cancel_credential_change">
                            <button type="submit" class="btn-action btn-action-delete" style="padding: 0.78rem 1.15rem;">
                                Cancelar Solicitação
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-grid-2">
                <!-- Card 1: Alteração de Login (E-mail) -->
                <div class="settings-card">
                    <h3 style="margin: 0 0 0.4rem; font-size: 1.15rem; color: #F6F5F0;">Alterar Login (E-mail de Acesso)</h3>
                    <p style="color: var(--cms-muted); font-size: 0.86rem; margin: 0 0 1.4rem; line-height: 1.5;">
                        Um código e link de confirmação serão enviados para validar a troca do seu login administrativo.
                    </p>

                    <form method="POST" action="/admin">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="action" value="request_email_change">

                        <div class="form-group">
                            <label class="form-label">Login Atual</label>
                            <input type="email" class="form-input" value="<?= htmlspecialchars($currentAdminEmail) ?>" disabled style="opacity: 0.7;">
                        </div>

                        <div class="form-group">
                            <label for="newEmailInput" class="form-label">Novo E-mail de Login *</label>
                            <input type="email" id="newEmailInput" name="new_email" class="form-input" placeholder="novo.email@lauraferreira.adv.br" required>
                        </div>

                        <div class="form-group">
                            <label for="confirmNewEmailInput" class="form-label">Confirmar Novo E-mail *</label>
                            <input type="email" id="confirmNewEmailInput" name="confirm_new_email" class="form-input" placeholder="Repita o novo e-mail" required>
                        </div>

                        <div class="form-group">
                            <label for="currentPassForEmail" class="form-label">Senha Atual (para validação) *</label>
                            <input type="password" id="currentPassForEmail" name="current_password" class="form-input" placeholder="Digite sua senha atual" required>
                        </div>

                        <button type="submit" class="btn-save-post" style="width: 100%; padding: 0.85rem 1.25rem;">
                            Solicitar Alteração de Login via E-mail
                        </button>
                    </form>
                </div>

                <!-- Card 2: Alteração de Senha -->
                <div class="settings-card">
                    <h3 style="margin: 0 0 0.4rem; font-size: 1.15rem; color: #F6F5F0;">Alterar Senha de Acesso</h3>
                    <p style="color: var(--cms-muted); font-size: 0.86rem; margin: 0 0 1.4rem; line-height: 1.5;">
                        Para proteger sua conta, enviaremos um código de confirmação para seu e-mail antes de ativar a nova senha.
                    </p>

                    <form method="POST" action="/admin">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="action" value="request_password_change">

                        <div class="form-group">
                            <label for="currentPassForPass" class="form-label">Senha Atual *</label>
                            <input type="password" id="currentPassForPass" name="current_password" class="form-input" placeholder="Digite sua senha atual" required>
                        </div>

                        <div class="form-group">
                            <label for="newPasswordInput" class="form-label">Nova Senha (mínimo 6 caracteres) *</label>
                            <input type="password" id="newPasswordInput" name="new_password" class="form-input" placeholder="Digite a nova senha" minlength="6" required>
                        </div>

                        <div class="form-group">
                            <label for="confirmNewPasswordInput" class="form-label">Confirmar Nova Senha *</label>
                            <input type="password" id="confirmNewPasswordInput" name="confirm_new_password" class="form-input" placeholder="Repita a nova senha" minlength="6" required>
                        </div>

                        <div class="form-group">
                            <label for="confirmEmailPassInput" class="form-label">E-mail para Receber a Confirmação *</label>
                            <input type="email" id="confirmEmailPassInput" name="confirmation_email" class="form-input" value="<?= htmlspecialchars($currentAdminEmail) ?>" required>
                        </div>

                        <button type="submit" class="btn-save-post" style="width: 100%; padding: 0.85rem 1.25rem;">
                            Solicitar Alteração de Senha via E-mail
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL DE PRÉ-VISUALIZAÇÃO DO ARTIGO (ESTILO NOTICIAS_BAIRRO / SITE REAL) -->
        <div class="cms-preview-modal" id="previewModal" aria-hidden="true">
            <div class="cms-preview-overlay" onclick="fecharPreviewModal()"></div>
            <div class="cms-preview-dialog">
                <div class="cms-preview-header">
                    <div class="cms-preview-tagline">
                        <span class="preview-badge-status">Modo de Pré-visualização</span>
                        <span>Exibição real do artigo para os pacientes no site</span>
                    </div>
                    <button type="button" class="cms-preview-close" onclick="fecharPreviewModal()" aria-label="Fechar Prévia">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>
                
                <div class="cms-preview-body">
                    <div style="padding: 2.5rem 1.75rem; background: #F6F5F0; border-radius: 12px; color: #30353B; font-family: 'Plus Jakarta Sans', sans-serif;">
                        <nav style="margin-bottom: 1rem; font-size: 0.85rem; color: #64748B;">
                            <span>Início</span> &gt; <span>Artigos &amp; Orientações</span>
                        </nav>

                        <h1 id="prevTitle" style="font-family: 'Playfair Display', serif; font-optical-sizing: auto; text-transform: uppercase; font-size: clamp(1.8rem, 3.5vw, 2.5rem); color: #182434; margin: 1rem 0; line-height: 1.3; font-weight: 700;">Título do Artigo</h1>

                        <div style="display: flex; gap: 0.75rem; align-items: center; font-size: 0.88rem; color: #64748B; margin-bottom: 1.5rem; flex-wrap: wrap;">
                            <span>Por <strong>Dra. Laura Ferreira</strong></span>
                            <span>•</span>
                            <span id="prevReadTime" style="color: #B5A188; font-weight: 600;">5 min de leitura</span>
                            <span>•</span>
                            <span>Direito da Saúde</span>
                        </div>

                        <div id="prevCoverWrapper" style="width: 100%; border-radius: 12px; overflow: hidden; margin-bottom: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                            <img id="prevCoverImg" src="" alt="Capa do Artigo" style="width: 100%; height: auto; max-height: 460px; object-fit: cover; display: block;">
                        </div>

                        <div id="prevSubtitle" style="font-size: 1.12rem; font-style: italic; color: #434B53; line-height: 1.6; margin-bottom: 2rem; padding-left: 1.15rem; border-left: 3px solid #B5A188;">
                        </div>

                        <div id="prevContent" style="font-size: 1.05rem; line-height: 1.8; color: #30353B;">
                        </div>

                        <div id="prevKeywordsWrapper" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(24,36,52,0.1); display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                            <span style="font-size: 0.85rem; font-weight: 700; color: #182434; text-transform: uppercase; letter-spacing: 0.05em;">Palavras-chave:</span>
                            <div id="prevKeywordsList" style="display: flex; flex-wrap: wrap; gap: 0.5rem;"></div>
                        </div>

                        <!-- CTA Demonstrativo na prévia -->
                        <div style="margin-top: 2.5rem; text-align: center; background: linear-gradient(135deg, rgba(181, 161, 136, 0.12) 0%, rgba(24, 36, 52, 0.06) 100%); border: 1px solid rgba(181, 161, 136, 0.35); border-top: 3px solid #B5A188; border-radius: 12px; padding: 2.25rem 1.5rem;">
                            <span style="display: inline-block; margin-bottom: 0.75rem; background: rgba(181,161,136,0.2); color: #182434; padding: 0.3rem 0.85rem; border-radius: 9999px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase;">Orientação Individual</span>
                            <h3 style="color: #182434; font-size: 1.35rem; margin-bottom: 0.5rem;">Você ou sua família estão enfrentando esta situação?</h3>
                            <p style="color: #4B5563; font-size: 0.95rem; margin-bottom: 1.25rem; max-width: 600px; margin-left: auto; margin-right: auto;">A Dra. Laura Ferreira analisa a documentação médica e contratual para indicar a via mais célere e segura para a defesa dos seus direitos.</p>
                            <button type="button" style="pointer-events: none; opacity: 0.9; margin: 0 auto; display: inline-flex; align-items: center; gap: 0.5rem; background: #25D366; color: #fff; padding: 0.75rem 1.75rem; border-radius: 9999px; font-weight: 700; border: none; font-size: 0.95rem;">
                                <span>Falar com a Advogada</span>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="cms-preview-footer">
                    <button type="button" class="btn-action" style="padding: 0.6rem 1.25rem; background: rgba(255,255,255,0.08);" onclick="fecharPreviewModal()">Fechar Prévia</button>
                </div>
            </div>
        </div>

    </main>

    <!-- Quill Editor Script -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

    <script>
        // ==============================================================================
        // MODO CLARO / ESCURO DO ADMIN-MAIN
        // ==============================================================================
        function aplicarModoTema(modo) {
            const adminMain = document.getElementById('adminMain');
            const label = document.getElementById('labelThemeToggle');
            if (modo === 'dark') {
                adminMain.classList.remove('light-mode');
                document.body.classList.remove('cms-light-mode');
                if (label) label.textContent = 'Modo Claro';
            } else {
                adminMain.classList.add('light-mode');
                document.body.classList.add('cms-light-mode');
                if (label) label.textContent = 'Modo Escuro';
            }
        }

        function alternarModoTema() {
            const adminMain = document.getElementById('adminMain');
            const isLight = adminMain.classList.contains('light-mode');
            const novoModo = isLight ? 'dark' : 'light';
            localStorage.setItem('cms_admin_theme', novoModo);
            aplicarModoTema(novoModo);
        }

        // Inicializa tema salvo (padrão: modo claro ativo no admin-main)
        (function() {
            const salvo = localStorage.getItem('cms_admin_theme') || 'light';
            aplicarModoTema(salvo);
        })();

        // Inicialização do Quill
        const quill = new Quill('#quillEditor', {
            theme: 'snow',
            placeholder: 'Escreva seu artigo jurídico aqui com títulos, parágrafos, listas e orientações...',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['blockquote', 'link'],
                    ['clean']
                ]
            }
        });

        // Tabs Switching
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabPanes = document.querySelectorAll('.tab-pane');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('active'));

                btn.classList.add('active');
                const target = document.getElementById(btn.dataset.tab);
                if (target) target.classList.add('active');
            });
        });

        // Auto Slug Generator (campo oculto)
        const fieldTitulo = document.getElementById('fieldTitulo');
        const fieldSlug = document.getElementById('fieldSlug');

        function gerarSlugAutomatico(texto) {
            return (texto || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
        }

        fieldTitulo.addEventListener('input', () => {
            if (!document.getElementById('fieldPostId').value) {
                fieldSlug.value = gerarSlugAutomatico(fieldTitulo.value);
            }
        });

        // Define se o envio será 'publicado' ou 'rascunho'
        function definirStatusEnvio(statusEscolhido) {
            const statusField = document.getElementById('fieldStatus');
            if (statusField) {
                statusField.value = statusEscolhido;
            }
            if (!fieldSlug.value && fieldTitulo.value) {
                fieldSlug.value = gerarSlugAutomatico(fieldTitulo.value);
            }
        }

        // Contagem de Caracteres & Tempo de Leitura Automático
        quill.on('text-change', () => {
            atualizarTempoLeituraAuto();
        });

        function atualizarTempoLeituraAuto() {
            const text = quill.getText().trim();
            const charCount = text.length;
            // Aproximadamente 900 caracteres por minuto de leitura
            const minutes = Math.max(1, Math.ceil(charCount / 900));
            const field = document.getElementById('fieldTempo');
            if (field) field.value = minutes;
            const notice = document.getElementById('charCountNotice');
            if (notice) {
                notice.textContent = `(~${charCount} caracteres • ${minutes} min de leitura)`;
            }
        }

        // Submissão do Formulário
        document.getElementById('articleForm').addEventListener('submit', function() {
            if (!fieldSlug.value && fieldTitulo.value) {
                fieldSlug.value = gerarSlugAutomatico(fieldTitulo.value);
            }
            document.getElementById('fieldConteudo').value = quill.root.innerHTML;
            atualizarTempoLeituraAuto();
        });

        // Abrir Novo Artigo
        function abrirNovoArtigo() {
            document.getElementById('fieldPostId').value = '';
            document.getElementById('fieldTitulo').value = '';
            document.getElementById('fieldSlug').value = '';
            document.getElementById('fieldStatus').value = 'publicado';
            document.getElementById('fieldSubtitulo').value = '';
            document.getElementById('fieldPalavrasChave').value = '';
            document.getElementById('fieldTempo').value = 1;
            document.getElementById('fieldImagemCapa').value = '';
            document.getElementById('fieldCapaUpload').value = '';
            quill.root.innerHTML = '';
            atualizarTempoLeituraAuto();
            
            document.getElementById('editorTabTitle').textContent = 'Novo Artigo';
            document.getElementById('formTitleText').textContent = 'Publicar Novo Artigo';
            const btnTextNovo = document.getElementById('btnSubmitPostText');
            if (btnTextNovo) {
                btnTextNovo.textContent = 'Salvar Artigo e Publicar';
            } else {
                document.getElementById('btnSubmitPost').textContent = 'Salvar Artigo e Publicar';
            }

            // Ativa aba editor
            document.getElementById('btnTabEditor').click();
        }

        // Editar Artigo
        function editarArtigo(post) {
            document.getElementById('fieldPostId').value = post.id || '';
            document.getElementById('fieldTitulo').value = post.titulo || '';
            document.getElementById('fieldSlug').value = post.slug || gerarSlugAutomatico(post.titulo || '');
            document.getElementById('fieldSubtitulo').value = post.subtitulo || '';
            document.getElementById('fieldPalavrasChave').value = post.palavras_chave || '';
            document.getElementById('fieldStatus').value = post.status || 'publicado';
            document.getElementById('fieldImagemCapa').value = post.imagem_capa || '';
            document.getElementById('fieldCapaUpload').value = '';
            
            quill.root.innerHTML = post.conteudo || '';
            atualizarTempoLeituraAuto();

            document.getElementById('editorTabTitle').textContent = 'Editar Artigo';
            document.getElementById('formTitleText').textContent = 'Editando: ' + (post.titulo || '');
            const btnTextEdit = document.getElementById('btnSubmitPostText');
            if (btnTextEdit) {
                btnTextEdit.textContent = 'Salvar Alterações';
            } else {
                document.getElementById('btnSubmitPost').textContent = 'Salvar Alterações';
            }

            // Ativa aba editor
            document.getElementById('btnTabEditor').click();
        }

        // ==============================================================================
        // MODO DE PRÉ-VISUALIZAÇÃO DO ARTIGO (ESTILO NOTICIAS_BAIRRO)
        // ==============================================================================
        function abrirPreviewArtigo(postData = null) {
            let titulo = '';
            let subtitulo = '';
            let conteudo = '';
            let capa = '';
            let palavrasChave = '';

            if (postData) {
                // Disparado a partir do card na listagem
                titulo = postData.titulo || '';
                subtitulo = postData.subtitulo || '';
                conteudo = postData.conteudo || '';
                capa = postData.imagem_capa || '';
                palavrasChave = postData.palavras_chave || '';
            } else {
                // Disparado do formulário do editor atual
                titulo = document.getElementById('fieldTitulo').value.trim() || 'Sem título definido';
                subtitulo = document.getElementById('fieldSubtitulo').value.trim();
                conteudo = quill.root.innerHTML;
                
                const fileInput = document.getElementById('fieldCapaUpload');
                if (fileInput && fileInput.files && fileInput.files[0]) {
                    capa = URL.createObjectURL(fileInput.files[0]);
                } else {
                    capa = document.getElementById('fieldImagemCapa').value.trim();
                }
                palavrasChave = document.getElementById('fieldPalavrasChave').value.trim();
            }

            // Calcula contagem de caracteres e tempo
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = conteudo;
            const textPlain = tempDiv.textContent || tempDiv.innerText || '';
            const charCount = textPlain.trim().length;
            const readMin = Math.max(1, Math.ceil(charCount / 900));

            // Popula os elementos do modal
            document.getElementById('prevTitle').textContent = titulo;
            document.getElementById('prevReadTime').textContent = `${readMin} min de leitura (${charCount} caracteres)`;

            const subEl = document.getElementById('prevSubtitle');
            if (subtitulo) {
                subEl.textContent = subtitulo;
                subEl.style.display = 'block';
            } else {
                subEl.style.display = 'none';
            }

            const coverWrap = document.getElementById('prevCoverWrapper');
            const coverImg = document.getElementById('prevCoverImg');
            if (capa) {
                coverImg.src = capa;
                coverWrap.style.display = 'block';
            } else {
                coverWrap.style.display = 'none';
            }

            document.getElementById('prevContent').innerHTML = conteudo || '<p><em>Nenhum conteúdo inserido ainda.</em></p>';

            // Palavras-chave
            const kwWrap = document.getElementById('prevKeywordsWrapper');
            const kwList = document.getElementById('prevKeywordsList');
            kwList.innerHTML = '';
            if (palavrasChave) {
                const tags = palavrasChave.split(',').map(s => s.trim()).filter(Boolean);
                tags.forEach(t => {
                    const pill = document.createElement('span');
                    pill.style.cssText = 'background: rgba(181, 161, 136, 0.15); color: #182434; border: 1px solid rgba(181, 161, 136, 0.4); padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.78rem; font-weight: 600;';
                    pill.textContent = '#' + t;
                    kwList.appendChild(pill);
                });
                kwWrap.style.display = 'flex';
            } else {
                kwWrap.style.display = 'none';
            }

            // Exibir o Modal
            const modal = document.getElementById('previewModal');
            modal.classList.add('active');
            modal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function fecharPreviewModal() {
            const modal = document.getElementById('previewModal');
            modal.classList.remove('active');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        // Tecla ESC para fechar preview
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') fecharPreviewModal();
        });
    </script>
</body>
</html>
