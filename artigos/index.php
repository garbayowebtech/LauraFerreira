<?php
/**
 * DRA. LAURA FERREIRA | DIREITO MÉDICO E DA SAÚDE
 * Página Geral de Artigos & Conteúdo Educativo
 */

$pageTitle = "Artigos & Orientações Jurídicas | Dra. Laura Ferreira Advocacia";
$pageDescription = "Artigos educativos sobre Direito Médico e da Saúde: negativas de planos, medicamentos de alto custo, terapias para TEA, reajustes abusivos, liminares e reembolso.";
$pageKeywords = "artigos direito medico, blog direito da saude, negativa plano de saude, reembolso plano de saude, autismo plano de saude, dra laura ferreira advogada";
$canonicalUrl = "https://lauraferreira.adv.br/artigos/";
$ogImage = "https://lauraferreira.adv.br/assets/artigos/pagou-pelo-tratamento-reembolso.webp";

require_once __DIR__ . '/../php/supabase.php';
require_once __DIR__ . '/../includes/header.php';

// Função auxiliar para extrair o texto completo do artigo (para busca em título, subtítulo e texto)
function extrairTextoCompletoArtigo(string $slug, string $conteudoHtml = ''): string {
    $partes = [];
    if (!empty($conteudoHtml)) {
        $partes[] = strip_tags(html_entity_decode($conteudoHtml, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $arquivoEstatico = __DIR__ . '/' . basename($slug) . '.php';
    if (file_exists($arquivoEstatico)) {
        $rawPhp = file_get_contents($arquivoEstatico);
        if ($rawPhp !== false) {
            if (preg_match('/<div class="article-single-content">(.*?)<\/article>/s', $rawPhp, $matches)) {
                $partes[] = strip_tags(html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            } else {
                // Remove blocos PHP e tags HTML
                $semPhp = preg_replace('/<\?php.*?\?>/s', ' ', $rawPhp);
                $partes[] = strip_tags(html_entity_decode($semPhp, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
        }
    }
    $textoLimpo = preg_replace('/\s+/u', ' ', implode(' ', $partes));
    return trim($textoLimpo);
}

// Busca artigos dinâmicos do Supabase (Multi-tenant)
$dynamicArticles = supabase_get('blog_posts', [
    'status' => 'eq.publicado',
    'order' => 'published_at.desc'
], 'blog_index_list');

if (!empty($dynamicArticles)) {
    $articles = [];
    foreach ($dynamicArticles as $p) {
        $slugItem = $p['slug'] ?? '';
        $articles[] = [
            'slug' => $slugItem,
            'title' => $p['titulo'] ?? '',
            'desc' => $p['subtitulo'] ?? '',
            'content' => extrairTextoCompletoArtigo($slugItem, ($p['conteudo'] ?? '') . ' ' . ($p['palavras_chave'] ?? '')),
            'read_time' => intval($p['tempo_leitura'] ?? 5) . ' min',
            'image' => $p['imagem_capa'] ?: '/assets/artigos/pagou-pelo-tratamento-reembolso.webp',
            'url' => '/artigos/' . urlencode($slugItem)
        ];
    }
} else {
    // Fallback gracioso com artigos locais existentes
    $articles = [
        [
            'slug' => 'pagou-pelo-tratamento-reembolso',
            'title' => 'Pagou pelo tratamento? Veja quando há direito ao reembolso!',
            'desc' => 'Em determinadas situações, o plano de saúde pode ser obrigado a ressarcir despesas médicas assumidas pelo próprio paciente.',
            'content' => extrairTextoCompletoArtigo('pagou-pelo-tratamento-reembolso'),
            'read_time' => '5 min',
            'image' => '/assets/artigos/pagou-pelo-tratamento-reembolso.webp',
            'url' => '/artigos/pagou-pelo-tratamento-reembolso'
        ],
        [
            'slug' => 'autismo-e-planos-de-saude',
            'title' => 'Autismo e Planos de Saúde: O Que Você Precisa Saber',
            'desc' => 'Entenda os principais direitos das pessoas com Transtorno do Espectro Autista e como agir diante de negativas, limitações e práticas abusivas dos planos.',
            'content' => extrairTextoCompletoArtigo('autismo-e-planos-de-saude'),
            'read_time' => '4 min',
            'image' => '/assets/artigos/autismo-e-planos-de-saude.webp',
            'url' => '/artigos/autismo-e-planos-de-saude'
        ],
        [
            'slug' => 'reajuste-plano-de-saude-quando-questionar',
            'title' => 'Reajuste de plano de saúde: quando questionar?',
            'desc' => 'Saiba quais fatores influenciam os reajustes, as regras impostas pela ANS e pelo Estatuto do Idoso e quando o aumento merece atenção jurídica.',
            'content' => extrairTextoCompletoArtigo('reajuste-plano-de-saude-quando-questionar'),
            'read_time' => '5 min',
            'image' => '/assets/artigos/reajuste-plano-de-saude-quando-questionar.webp',
            'url' => '/artigos/reajuste-plano-de-saude-quando-questionar'
        ],
        [
            'slug' => 'custos-plano-coparticipacao',
            'title' => 'Quando os custos do plano começam a comprometer o tratamento',
            'desc' => 'Entenda como funcionam as coparticipações, as regras da ANS e por que cobranças excessivas têm sido cada vez mais questionadas judicialmente.',
            'content' => extrairTextoCompletoArtigo('custos-plano-coparticipacao'),
            'read_time' => '4 min',
            'image' => '/assets/artigos/custos-plano-coparticipacao.webp',
            'url' => '/artigos/custos-plano-coparticipacao'
        ],
        [
            'slug' => 'medicamento-alto-custo-o-que-fazer',
            'title' => 'Plano de saúde negou medicamento de alto custo. O que fazer?',
            'desc' => 'Saiba o que fazer quando a negativa coloca o sucesso do tratamento em risco e conheça a jurisprudência que garante o fornecimento imediato.',
            'content' => extrairTextoCompletoArtigo('medicamento-alto-custo-o-que-fazer'),
            'read_time' => '4 min',
            'image' => '/assets/artigos/medicamento-alto-custo-o-que-fazer.webp',
            'url' => '/artigos/medicamento-alto-custo-o-que-fazer'
        ],
        [
            'slug' => 'cirurgia-urgente-sem-especialista',
            'title' => 'Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?',
            'desc' => 'Entenda quais são os seus direitos como paciente e saiba como a Justiça determina o custeio em hospitais e médicos particulares.',
            'content' => extrairTextoCompletoArtigo('cirurgia-urgente-sem-especialista'),
            'read_time' => '4 min',
            'image' => '/assets/artigos/cirurgia-urgente-sem-especialista.webp',
            'url' => '/artigos/cirurgia-urgente-sem-especialista'
        ]
    ];
}
?>

<!-- Schema.org Blog/CollectionPage -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Artigos & Orientações Jurídicas em Direito da Saúde",
  "description": "Conteúdo especializado e educativo publicado pela Dra. Laura Ferreira sobre direitos dos pacientes perante planos de saúde e SUS.",
  "url": "https://lauraferreira.adv.br/artigos/",
  "publisher": {
    "@type": "Organization",
    "name": "Dra. Laura Ferreira Advocacia",
    "logo": {
      "@type": "ImageObject",
      "url": "https://lauraferreira.adv.br/assets/logo_1.png"
    }
  }
}
</script>

<!-- HERO DO BLOG / HUB DE ARTIGOS -->
<section class="blog-hub-hero">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="Navegação estruturada" class="article-breadcrumb" style="justify-content: center; margin-bottom: 1.25rem;">
            <a href="/">Início</a> &gt; 
            <span>Artigos &amp; Orientações Jurídicas</span>
        </nav>

        <span class="badge badge-ivory" style="margin-bottom: 1rem;">Conteúdo Educativo &amp; Informativo</span>
        <h1 class="blog-hub-title">Artigos &amp; Orientações em Direito da Saúde</h1>
        <p class="blog-hub-subtitle">
            Informação jurídica clara, técnica e acessível para ajudar pacientes e familiares a compreenderem seus direitos fundamentais diante de negativas, limitações e urgências médicas.
        </p>

        <!-- Barra de Busca por Palavras (Título, Subtítulo ou Texto) -->
        <div class="blog-search-container">
            <div class="blog-search-box">
                <svg class="blog-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input 
                    type="search" 
                    id="articleSearchInput" 
                    class="blog-search-input" 
                    placeholder="Buscar artigos por palavra ou tema (ex: autismo, reembolso, cirurgia, reajuste)..." 
                    aria-label="Buscar artigos por palavra no título, subtítulo ou texto"
                    autocomplete="off"
                >
                <button type="button" id="articleSearchClear" class="blog-search-clear" aria-label="Limpar busca" style="display: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div id="articleSearchStatus" class="blog-search-status" aria-live="polite"></div>
        </div>
    </div>
</section>

<!-- GRADE DE ARTIGOS -->
<section class="section" style="padding-top: 2rem; background: var(--color-bg-main);">
    <div class="container">
        <div class="articles-archive-grid" id="articlesGrid">
            <?php foreach ($articles as $art): ?>
                <article 
                    class="article-archive-card" 
                    data-title="<?= htmlspecialchars($art['title'], ENT_QUOTES, 'UTF-8') ?>"
                    data-subtitle="<?= htmlspecialchars($art['desc'], ENT_QUOTES, 'UTF-8') ?>"
                    data-content="<?= htmlspecialchars($art['content'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
                    <a href="<?= $art['url'] ?>" class="article-archive-thumb-link" aria-label="Ler: <?= htmlspecialchars($art['title']) ?>">
                        <div class="article-archive-thumb">
                            <img src="<?= $art['image'] ?>" alt="<?= htmlspecialchars($art['title']) ?>" loading="lazy" width="600" height="340">
                        </div>
                    </a>
                    <div class="article-archive-body">
                        <div class="article-meta">
                            <span>⏱ <?= $art['read_time'] ?> de leitura</span>
                        </div>
                        <h2 class="article-archive-card-title">
                            <a href="<?= $art['url'] ?>"><?= htmlspecialchars($art['title']) ?></a>
                        </h2>
                        <p class="article-archive-card-desc">
                            <?= htmlspecialchars($art['desc']) ?>
                        </p>
                        <a href="<?= $art['url'] ?>" class="area-card-cta">
                            <span>Ler Artigo Completo</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Estado Vazio da Busca -->
        <div id="articleSearchEmpty" class="blog-search-empty" style="display: none;">
            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" style="color: var(--color-terracotta); margin-bottom: 0.75rem;">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <h3 style="color: var(--color-slate-dark); font-size: 1.3rem; margin-bottom: 0.5rem;">
                Nenhum artigo encontrado para "<span id="emptySearchTerm"></span>"
            </h3>
            <p style="color: #4B5563; font-size: 0.96rem; max-width: 520px; margin: 0 auto 1.25rem;">
                Não encontramos nenhum artigo com esse termo no título, subtítulo ou texto. Tente buscar por outras palavras (ex: <strong>autismo</strong>, <strong>reembolso</strong>, <strong>cirurgia</strong>, <strong>medicamento</strong> ou <strong>reajuste</strong>).
            </p>
            <button type="button" class="btn btn-outline" id="btnResetSearch">
                <span>Limpar Busca e Ver Todos os Artigos</span>
            </button>
        </div>

        <!-- Botão Voltar ao Início após a lista de artigos -->
        <div class="articles-back-home-wrap">
            <a href="/" class="btn btn-outline btn-lg">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Voltar ao Início</span>
            </a>
        </div>
    </div>
</section>

<!-- SEÇÃO CTA INFORMATIVA DA DRA. LAURA -->
<section class="section section-slate" style="position: relative; overflow: hidden;">
    <div class="container text-center" style="max-width: 800px; text-align: center;">
        <div style="display: flex; justify-content: center; width: 100%; margin-bottom: 1rem;">
            <span class="badge badge-ivory">Orientação Individual</span>
        </div>
        <h2 style="color: var(--color-white); font-size: clamp(1.75rem, 3.5vw, 2.4rem); margin-bottom: 1rem;">
            Precisa de uma avaliação imediata da sua documentação?
        </h2>
        <p style="color: #9CA3AF; font-size: 1.05rem; line-height: 1.7; margin-bottom: 2rem;">
            Cada situação possui particularidades médicas e contratuais que demandam análise técnica especializada. Entre em contato diretamente com a Dra. Laura Ferreira para entender os caminhos legais disponíveis.
        </p>
        <div style="display: flex; justify-content: center; width: 100%; margin-bottom: 1.25rem;">
            <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura%20Ferreira.%20Gostaria%20de%20uma%20orienta%C3%A7%C3%A3o%20jur%C3%ADdica%20especializada." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-lg">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                <span>Falar com a Advogada</span>
            </a>
        </div>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="/#triagem" class="btn btn-outline-white btn-lg">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Fazer Pré-Avaliação Interativa</span>
            </a>
            <a href="/" class="btn btn-outline-white btn-lg">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Voltar ao Início</span>
            </a>
        </div>
    </div>
</section>

<!-- Script de Busca por Palavras (Título, Subtítulo e Texto) -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('articleSearchInput');
    const clearBtn = document.getElementById('articleSearchClear');
    const resetBtn = document.getElementById('btnResetSearch');
    const statusBox = document.getElementById('articleSearchStatus');
    const emptyBox = document.getElementById('articleSearchEmpty');
    const emptyTerm = document.getElementById('emptySearchTerm');
    const cards = Array.from(document.querySelectorAll('.article-archive-card'));

    function normalizarTexto(str) {
        return (str || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    // Pré-indexa título, subtítulo e texto de cada artigo para busca instantânea
    const indexedCards = cards.map(card => {
        const title = card.dataset.title || '';
        const subtitle = card.dataset.subtitle || '';
        const content = card.dataset.content || '';
        return {
            el: card,
            searchable: normalizarTexto(title + ' ' + subtitle + ' ' + content)
        };
    });

    function filtrarArtigosPorPalavra() {
        const rawQuery = searchInput ? searchInput.value.trim() : '';
        const normQuery = normalizarTexto(rawQuery);
        const terms = normQuery.split(/\s+/).filter(Boolean);

        if (clearBtn) {
            clearBtn.style.display = rawQuery.length > 0 ? 'inline-flex' : 'none';
        }

        let visibleCount = 0;

        indexedCards.forEach(item => {
            const matches = terms.length === 0 || terms.every(term => item.searchable.includes(term));
            if (matches) {
                item.el.style.display = 'flex';
                item.el.style.opacity = '1';
                visibleCount++;
            } else {
                item.el.style.display = 'none';
                item.el.style.opacity = '0';
            }
        });

        if (statusBox) {
            if (terms.length > 0) {
                statusBox.textContent = visibleCount === 1
                    ? `1 artigo encontrado para "${rawQuery}"`
                    : `${visibleCount} artigos encontrados para "${rawQuery}"`;
            } else {
                statusBox.textContent = '';
            }
        }

        if (emptyBox) {
            if (visibleCount === 0 && terms.length > 0) {
                if (emptyTerm) emptyTerm.textContent = rawQuery;
                emptyBox.style.display = 'flex';
            } else {
                emptyBox.style.display = 'none';
            }
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filtrarArtigosPorPalavra);

        // Suporte a parâmetro ?q= ou ?busca= na URL
        const params = new URLSearchParams(window.location.search);
        const initialQuery = params.get('q') || params.get('busca');
        if (initialQuery) {
            searchInput.value = initialQuery;
            filtrarArtigosPorPalavra();
        }
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
                filtrarArtigosPorPalavra();
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
                filtrarArtigosPorPalavra();
            }
        });
    }
});
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
