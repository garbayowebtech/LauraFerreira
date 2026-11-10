<?php
/**
 * DRA. LAURA FERREIRA | RENDERIZADOR DINÂMICO DE ARTIGOS (SSR)
 * Suporte a Palavras-chave & Algoritmo de Recomendação Inteligente
 */
require_once __DIR__ . '/../php/supabase.php';

$slug = preg_replace('/[^a-zA-Z0-9_-]/', '', trim($_GET['slug'] ?? ''));
if (empty($slug)) {
    header('Location: /artigos');
    exit;
}

// Categorias mapeadas
$catMap = [
    'direito-dos-planos' => 'Direito dos Planos',
    'medicamentos-alto-custo' => 'Medicamentos de Alto Custo',
    'terapias-tea' => 'Terapias & TEA',
    'cirurgias-urgencias' => 'Cirurgias & Urgências',
    'reajustes-consumidor' => 'Reajustes & Consumidor'
];

// Artigos padrão para fallback de alta disponibilidade
$fallbackArticles = [
    'pagou-pelo-tratamento-reembolso' => [
        'slug' => 'pagou-pelo-tratamento-reembolso',
        'titulo' => 'Pagou pelo tratamento? Veja quando há direito ao reembolso!',
        'subtitulo' => 'Em determinadas situações, o plano de saúde pode ser obrigado a ressarcir despesas médicas assumidas pelo próprio paciente.',
        'conteudo' => '<p>Quando contratamos um plano de saúde, a expectativa é ter cobertura assistencial nos momentos em que mais precisamos. No entanto, recusas injustificadas ou ausência de profissionais credenciados aptos na rede levam muitos pacientes a custear exames, cirurgias ou internações do próprio bolso.</p><p>Nessas hipóteses, a legislação de saúde suplementar e a jurisprudência dominante reconhecem o direito ao reembolso integral ou parcial dos valores desembolsados.</p><h3>Principais hipóteses de reembolso:</h3><ul><li><strong>Ausência de profissional ou hospital credenciado:</strong> Quando não há médico ou clínica habilitada no município da demanda;</li><li><strong>Urgência ou emergência médica:</strong> Quando o quadro clínico grave inviabilizou a busca da rede própria da operadora;</li><li><strong>Recusa indevida de cobertura:</strong> Quando o plano negou autorização para procedimento coberto por lei, forçando o paciente a pagar.</li></ul><p>A Lei dos Planos de Saúde (Lei nº 9.656/1998, art. 12, VI) estabelece que o reembolso é obrigatório nos casos de urgência ou emergência quando não for possível a utilização dos serviços próprios ou conveniados.</p>',
        'categoria_slug' => 'direito-dos-planos',
        'tempo_leitura' => 5,
        'imagem_capa' => '/assets/artigos/pagou-pelo-tratamento-reembolso.webp',
        'palavras_chave' => 'reembolso plano de saude, despesas medicas, urgencia emergencia, rede credenciada ausente, ressarcimento ans, liminar saude',
        'published_at' => '2026-03-01'
    ],
    'autismo-e-planos-de-saude' => [
        'slug' => 'autismo-e-planos-de-saude',
        'titulo' => 'Autismo e Planos de Saúde: O Que Você Precisa Saber',
        'subtitulo' => 'Entenda os principais direitos das pessoas com Transtorno do Espectro Autista e como agir diante de negativas, limitações e práticas abusivas dos planos.',
        'conteudo' => '<p>O tratamento do Transtorno do Espectro Autista (TEA) exige abordagem multidisciplinar intensiva, incluindo Método ABA, fonoaudiologia, terapia ocupacional e psicopedagogia.</p><p>A Resolução Normativa 539/2022 da ANS e a jurisprudência consolidada do Superior Tribunal de Justiça (STJ) pacificaram que as operadoras de saúde não podem impor limite de sessões ou teto temporal para os tratamentos prescritos pelo médico assistente.</p><h3>Direitos fundamentais do paciente com TEA:</h3><ul><li><strong>Cobertura ilimitada de terapias:</strong> Não pode haver limitação anual ou semestral de sessões multidisciplinares;</li><li><strong>Métodos específicos indicados pelo médico:</strong> Se o neuropediatra prescrever intervenção pelo método ABA, Denver ou equivalente, o plano deve custear;</li><li><strong>Rede credenciada próxima:</strong> O deslocamento não pode onerar ou prejudicar o desenvolvimento da criança.</li></ul>',
        'categoria_slug' => 'terapias-tea',
        'tempo_leitura' => 4,
        'imagem_capa' => '/assets/artigos/autismo-e-planos-de-saude.webp',
        'palavras_chave' => 'autismo plano de saude, tea, metodo aba, fonoaudiologia, terapia ocupacional, rol da ans, limite de sessoes, psicopedagogia',
        'published_at' => '2026-03-05'
    ],
    'reajuste-plano-de-saude-quando-questionar' => [
        'slug' => 'reajuste-plano-de-saude-quando-questionar',
        'titulo' => 'Reajuste de plano de saúde: quando questionar?',
        'subtitulo' => 'Saiba quais fatores influenciam os reajustes, as regras impostas pela ANS e pelo Estatuto do Idoso e quando o aumento merece atenção jurídica.',
        'conteudo' => '<p>Aumentos abusivos de mensalidade por mudança de faixa etária (notadamente a fatídica faixa dos 59 anos) e reajustes por sinistralidade sem justificativa atuarial clara são causas frequentes de cancelamento forçado de convênios.</p><p>O Poder Judiciário tem reiteradamente anulado aumentos desproporcionais, restituindo as mensalidades ao patamar justo e determinando a devolução das quantias pagas a mais nos últimos 3 anos.</p><h3>Situações comuns de abusividade:</h3><ul><li><strong>Aumento aos 59 anos:</strong> Percentuais desproporcionais aplicados na véspera de completar 60 anos;</li><li><strong>Reajuste por sinistralidade em contratos coletivos:</strong> Índices fixados arbitrariamente sem demonstração contábil;</li><li><strong>Acúmulo de reajustes:</strong> Aplicação simultânea de índices anuais e etários gerando onerosidade excessiva ao consumidor.</li></ul>',
        'categoria_slug' => 'reajustes-consumidor',
        'tempo_leitura' => 5,
        'imagem_capa' => '/assets/artigos/reajuste-plano-de-saude-quando-questionar.webp',
        'palavras_chave' => 'reajuste abusivo plano de saude, aumento 59 anos, faixa etaria, sinistralidade, estatuto do idoso, revisao de contrato, ans',
        'published_at' => '2026-03-08'
    ],
    'custos-plano-coparticipacao' => [
        'slug' => 'custos-plano-coparticipacao',
        'titulo' => 'Quando os custos do plano começam a comprometer o tratamento',
        'subtitulo' => 'Entenda como funcionam as coparticipações, as regras da ANS e por que cobranças excessivas têm sido cada vez mais questionadas judicialmente.',
        'conteudo' => '<p>A coparticipação em planos de saúde foi criada com o objetivo de conscientizar o uso dos serviços médicos, mas não pode funcionar como uma barreira financeira intransponível que impeça o acesso à saúde do paciente.</p><p>Cobranças cumulativas que superem a capacidade financeira do beneficiário, especialmente em tratamentos continuados (como quimioterapia, hemodiálise e terapias infantis), são consideradas abusivas pelo Código de Defesa do Consumidor.</p>',
        'categoria_slug' => 'reajustes-consumidor',
        'tempo_leitura' => 4,
        'imagem_capa' => '/assets/artigos/custos-plano-coparticipacao.webp',
        'palavras_chave' => 'coparticipacao plano de saude, custos excessivos, limite percentual ans, terapias continuadas, doenca cronica, direito do consumidor',
        'published_at' => '2026-03-12'
    ],
    'medicamento-alto-custo-o-que-fazer' => [
        'slug' => 'medicamento-alto-custo-o-que-fazer',
        'titulo' => 'Plano de saúde negou medicamento de alto custo. O que fazer?',
        'subtitulo' => 'Saiba o que fazer quando a negativa coloca o sucesso do tratamento em risco e conheça a jurisprudência que garante o fornecimento imediato.',
        'conteudo' => '<p>A prescrição médica é soberana. Nenhum plano de saúde ou órgão público pode substituir a conduta do médico assistente que indicou fármaco especial oncológico, biológico ou imunoterápico indispensável à sobrevida do paciente.</p><p>Com um relatório clínico fundamentado, é possível ingressar com ação judicial com pedido de liminar para compelir o fornecimento tempestivo do medicamento pelo plano ou pelo Estado (SUS).</p>',
        'categoria_slug' => 'medicamentos-alto-custo',
        'tempo_leitura' => 4,
        'imagem_capa' => '/assets/artigos/medicamento-alto-custo-o-que-fazer.webp',
        'palavras_chave' => 'medicamento de alto custo, negativa de remedio, quimioterapia, imunoterapia, rol ans exemplificativo, liminar judicial saude',
        'published_at' => '2026-03-15'
    ],
    'cirurgia-urgente-sem-especialista' => [
        'slug' => 'cirurgia-urgente-sem-especialista',
        'titulo' => 'Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?',
        'subtitulo' => 'Entenda quais são os seus direitos como paciente e saiba como a Justiça determina o custeio em hospitais e médicos particulares.',
        'conteudo' => '<p>Em situações de urgência e emergência cirúrgica, o tempo de resposta é crucial para evitar danos irreparáveis ou sequelas permanentes ao paciente.</p><p>A operadora é obrigada por lei a fornecer profissional credenciado apto e leito cirúrgico ou, na ausência destes na região, custear integralmente o procedimento na rede particular não credenciada.</p>',
        'categoria_slug' => 'cirurgias-urgencias',
        'tempo_leitura' => 4,
        'imagem_capa' => '/assets/artigos/cirurgia-urgente-sem-especialista.webp',
        'palavras_chave' => 'cirurgia urgente, falta de especialista credenciado, hospital particular custeado pelo plano, liminar de cirurgia, opme protese',
        'published_at' => '2026-03-18'
    ]
];

// 1. Busca no Supabase
$post = null;
$result = supabase_get('blog_posts', [
    'slug' => 'eq.' . $slug,
    'status' => 'eq.publicado'
], 'post_' . $slug);

if (!empty($result) && isset($result[0])) {
    $post = $result[0];
}

// 2. Fallback caso não esteja no Supabase
if (!$post && isset($fallbackArticles[$slug])) {
    $post = $fallbackArticles[$slug];
}

// 3. Fallback estático ou enriquecimento com conteúdo integral do arquivo estático
$staticFile = __DIR__ . '/' . basename($slug) . '.php';
if (!$post && file_exists($staticFile)) {
    require $staticFile;
    exit;
}

if ($post && file_exists($staticFile)) {
    $rawStatic = @file_get_contents($staticFile);
    if ($rawStatic && preg_match('/<div class="article-single-content">(.*?)<\/div>\s*<!-- Caixa de Apoio/s', $rawStatic, $m)) {
        // Remove a assinatura duplicada do final do bloco estático, pois post.php já renderiza a assinatura
        $fullStaticHtml = preg_replace('/<p><strong>Laura Ferreira Machado Silva<\/strong>.*?<\/p>/s', '', trim($m[1]));
        if (mb_strlen($fullStaticHtml) > mb_strlen($post['conteudo'] ?? '')) {
            $post['conteudo'] = trim($fullStaticHtml);
        }
    }
}

// 4. Se não encontrou, redireciona para a listagem
if (!$post) {
    http_response_code(404);
    header('Location: /artigos');
    exit;
}

$pageTitle = ($post['titulo'] ?? 'Artigo') . " | Dra. Laura Ferreira";
$pageDescription = $post['subtitulo'] ?? 'Artigo informativo sobre Direito Médico e da Saúde pela Dra. Laura Ferreira.';
$pageKeywords = !empty($post['palavras_chave']) ? $post['palavras_chave'] : "direito médico, direito da saúde, plano de saúde, Dra Laura Ferreira";
$canonicalUrl = "https://lauraferreira.adv.br/artigos/" . urlencode($slug);
$rawCover = !empty($post['imagem_capa']) ? $post['imagem_capa'] : "/assets/logo_1.png";
$ogImage = (strpos($rawCover, 'http') === 0) ? $rawCover : ("https://lauraferreira.adv.br" . $rawCover);
$ogType = "article";
$categoriaNome = $catMap[$post['categoria_slug'] ?? ''] ?? 'Direito da Saúde';

// ==============================================================================
// ALGORITMO DE RECOMENDAÇÃO BASEADO EM PALAVRAS-CHAVE E CATEGORIA
// ==============================================================================
$allArticles = supabase_get('blog_posts', [
    'status' => 'eq.publicado',
    'order' => 'published_at.desc'
], 'all_published_posts') ?? [];

if (empty($allArticles)) {
    $allArticles = array_values($fallbackArticles);
}

// Mescla palavras-chave do fallback caso o registro do Supabase não possua ainda
if (empty($post['palavras_chave']) && isset($fallbackArticles[$slug]['palavras_chave'])) {
    $post['palavras_chave'] = $fallbackArticles[$slug]['palavras_chave'];
}

function recomendarArtigosPorPalavrasChave($postAtual, $artigosCandidatos, $limite = 3) {
    $slugAtual = $postAtual['slug'] ?? '';
    $rawKw = $postAtual['palavras_chave'] ?? '';
    
    // Tokens do artigo atual
    $currentTokens = array_filter(array_map('trim', explode(',', mb_strtolower($rawKw))));
    
    // Stopwords para tokens do título
    $stopWords = ['de','do','da','dos','das','em','no','na','nos','nas','por','para','com','que','o','a','os','as','um','uma','e','ou','se','quando','como','seu','sua','pelo','pela','mais','menos','sobre'];
    $titleWords = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($postAtual['titulo'] ?? ''));
    $titleTokens = array_filter($titleWords, function($w) use ($stopWords) {
        return mb_strlen($w) >= 4 && !in_array($w, $stopWords);
    });

    $pontuados = [];
    foreach ($artigosCandidatos as $cand) {
        if (($cand['slug'] ?? '') === $slugAtual) continue;

        $score = 0;
        $matchedTags = [];

        // Tokens do candidato
        $candKwRaw = $cand['palavras_chave'] ?? '';
        $candKwTokens = array_filter(array_map('trim', explode(',', mb_strtolower($candKwRaw))));

        // 1. Afinidade de Palavras-chave Diretas (peso 4)
        foreach ($currentTokens as $token) {
            if (mb_strlen($token) < 3) continue;
            foreach ($candKwTokens as $ct) {
                if ($token === $ct || str_contains($ct, $token) || str_contains($token, $ct)) {
                    $score += 4;
                    $matchedTags[] = $ct;
                }
            }
            // Match no título do candidato (peso 2)
            if (!empty($cand['titulo']) && mb_stripos($cand['titulo'], $token) !== false) {
                $score += 2;
            }
        }

        // 2. Afinidade por termos-chave do título (peso 2)
        foreach ($titleTokens as $tw) {
            if (!empty($cand['titulo']) && mb_stripos($cand['titulo'], $tw) !== false) {
                $score += 2;
            }
            foreach ($candKwTokens as $ct) {
                if (str_contains($ct, $tw)) {
                    $score += 2;
                }
            }
        }

        // 3. Mesma Categoria Jurídica (peso 3)
        if (!empty($postAtual['categoria_slug']) && !empty($cand['categoria_slug']) && $postAtual['categoria_slug'] === $cand['categoria_slug']) {
            $score += 3;
        }

        $cand['_relevance_score'] = $score;
        $cand['_matched_tags'] = array_unique($matchedTags);
        $pontuados[] = $cand;
    }

    // Ordenação decrescente de relevância
    usort($pontuados, function($a, $b) {
        if ($b['_relevance_score'] !== $a['_relevance_score']) {
            return $b['_relevance_score'] <=> $a['_relevance_score'];
        }
        return strcmp($b['published_at'] ?? '', $a['published_at'] ?? '');
    });

    return array_slice($pontuados, 0, $limite);
}

$relatedPosts = recomendarArtigosPorPalavrasChave($post, $allArticles, 3);

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Schema.org Article & BreadcrumbList JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": <?= json_encode($canonicalUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  },
  "headline": <?= json_encode($post['titulo'], JSON_UNESCAPED_UNICODE) ?>,
  "description": <?= json_encode($post['subtitulo'] ?? '', JSON_UNESCAPED_UNICODE) ?>,
  "image": <?= json_encode($ogImage, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>,
  "author": {
    "@type": "Person",
    "name": "Dra. Laura Ferreira",
    "jobTitle": "Advogada Especialista em Direito Médico e da Saúde",
    "url": "https://lauraferreira.adv.br"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Dra. Laura Ferreira Advocacia",
    "logo": {
      "@type": "ImageObject",
      "url": "https://lauraferreira.adv.br/assets/logo_1.png"
    }
  },
  "datePublished": <?= json_encode($post['published_at'] ?? date('c')) ?>,
  "dateModified": <?= json_encode($post['updated_at'] ?? $post['published_at'] ?? date('c')) ?>
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Início",
      "item": "https://lauraferreira.adv.br/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Artigos & Orientações",
      "item": "https://lauraferreira.adv.br/artigos/"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": <?= json_encode($post['titulo'], JSON_UNESCAPED_UNICODE) ?>,
      "item": <?= json_encode($canonicalUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    }
  ]
}
</script>

<article class="article-single-section">
    <div class="container container-narrow">
        
        <!-- Breadcrumb -->
        <nav aria-label="Navegação estruturada" class="article-breadcrumb">
            <a href="/">Início</a> &gt; 
            <a href="/artigos/">Artigos &amp; Orientações</a>
        </nav>

        <h1 class="article-single-title">
            <?= htmlspecialchars($post['titulo']) ?>
        </h1>

        <div class="article-single-meta">
            <span>Por <strong>Dra. Laura Ferreira</strong></span>
            <span>•</span>
            <span><?= intval($post['tempo_leitura'] ?? 5) ?> min de leitura</span>
            <span>•</span>
            <span>Direito Médico e da Saúde</span>
        </div>

        <?php if (!empty($post['imagem_capa'])): ?>
            <!-- Imagem de Capa do Artigo -->
            <div class="article-single-featured-img">
                <img src="<?= htmlspecialchars($post['imagem_capa']) ?>" alt="<?= htmlspecialchars($post['titulo']) ?>" width="1200" height="675" loading="eager" fetchpriority="high">
            </div>
        <?php endif; ?>

        <!-- Conteúdo do Artigo -->
        <div class="article-single-content">
            <?= $post['conteudo'] ?>
            
            <p style="margin-top: 2rem;">
                <strong>Dra. Laura Ferreira</strong><br>
                Advogada especialista em Direito Médico e Direito da Saúde.<br>
                Instagram e demais canais: <a href="https://www.instagram.com/lauraferreiraadv/" target="_blank" rel="noopener noreferrer" style="color: var(--color-slate-dark); font-weight: 600;">@lauraferreiraadv</a>
            </p>
        </div>

        <!-- Palavras-chave / Tags Temáticas -->
        <?php if (!empty($post['palavras_chave'])): ?>
            <div class="article-keywords-block">
                <span class="article-keywords-label">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                    Palavras-chave:
                </span>
                <div class="article-keywords-list">
                    <?php foreach (array_filter(array_map('trim', explode(',', $post['palavras_chave']))) as $kw): ?>
                        <span class="keyword-pill">#<?= htmlspecialchars($kw) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Caixa de Apoio & Contato Direto -->
        <div class="article-cta-box" style="margin-top: 2.5rem;">
            <div class="article-cta-box__inner">
                <div>
                    <span class="badge badge-terracotta" style="margin-bottom: 0.75rem;">Orientação Individual</span>
                    <h3 style="color: var(--color-slate-dark); font-size: 1.4rem; margin-bottom: 0.6rem;">
                        Você ou sua família estão enfrentando esta situação?
                    </h3>
                    <p style="color: #4B5563; font-size: 0.98rem; margin-bottom: 0;">
                        A Dra. Laura Ferreira analisa a documentação médica e contratual para indicar a via mais célere e segura para a defesa dos seus direitos.
                    </p>
                </div>
                <div style="width: 100%; display: flex; justify-content: center;">
                    <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura%20Ferreira.%20Li%20seu%20artigo%20sobre%20<?= urlencode($post['titulo']) ?>%20e%20gostaria%20de%20uma%20orienta%C3%A7%C3%A3o." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-lg">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Falar com a Advogada</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Seção de Artigos Recomendados por Afinidade de Palavras-chave -->
        <?php if (!empty($relatedPosts)): ?>
            <section class="related-articles-section">
                <div class="related-articles-header">
                    <span class="badge badge-ivory">Recomendados para Você</span>
                    <h2 class="related-articles-title">Artigos Relacionados &amp; Leituras Complementares</h2>
                    <p class="related-articles-desc">Matérias jurídicas sugeridas com base nos temas e precedentes deste artigo</p>
                </div>

                <div class="related-articles-grid">
                    <?php foreach ($relatedPosts as $rel): ?>
                        <?php 
                            $relUrl = '/artigos/' . urlencode($rel['slug']);
                        ?>
                        <article class="related-card">
                            <a href="<?= $relUrl ?>" class="related-card-thumb-link" aria-label="Ler: <?= htmlspecialchars($rel['titulo']) ?>">
                                <div class="related-card-thumb">
                                    <img src="<?= htmlspecialchars($rel['imagem_capa'] ?: '/assets/artigos/pagou-pelo-tratamento-reembolso.webp') ?>" alt="<?= htmlspecialchars($rel['titulo']) ?>" loading="lazy" width="400" height="225">
                                </div>
                            </a>
                            <div class="related-card-body">
                                <div class="related-card-meta">
                                    <span>⏱ <?= intval($rel['tempo_leitura'] ?? 5) ?> min de leitura</span>
                                </div>
                                <h3 class="related-card-title">
                                    <a href="<?= $relUrl ?>"><?= htmlspecialchars($rel['titulo']) ?></a>
                                </h3>
                                <p class="related-card-desc"><?= htmlspecialchars($rel['subtitulo'] ?? '') ?></p>

                                <a href="<?= $relUrl ?>" class="related-card-cta">
                                    <span>Ler Artigo Completo</span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Voltar para todos os artigos -->
        <div style="margin-top: 3.5rem; text-align: center;">
            <a href="/artigos/" class="btn btn-outline" style="border-radius: var(--radius-full);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Ver Todos os Artigos e Orientações</span>
            </a>
        </div>

    </div>
</article>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
