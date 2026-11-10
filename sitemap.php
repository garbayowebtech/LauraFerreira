<?php
/**
 * DRA. LAURA FERREIRA | DIREITO MÉDICO E DA SAÚDE
 * Dynamic XML Sitemap Generator for SEO Crawlers (Static + Supabase CMS)
 */

require_once __DIR__ . '/php/supabase.php';

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['HTTP_HOST'] ?? '') === 'lauraferreira.adv.br');
$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'lauraferreira.adv.br';
$baseUrl = "{$scheme}://{$host}";
$today = date('Y-m-d');

// Artigos estáticos base
$articleSlugs = [
    'pagou-pelo-tratamento-reembolso' => '2026-03-01',
    'autismo-e-planos-de-saude' => '2026-03-05',
    'reajuste-plano-de-saude-quando-questionar' => '2026-03-08',
    'custos-plano-coparticipacao' => '2026-03-12',
    'medicamento-alto-custo-o-que-fazer' => '2026-03-15',
    'cirurgia-urgente-sem-especialista' => '2026-03-18',
    'plano-negou-cirurgia' => '2026-03-20',
    'medicamentos-alto-custo' => '2026-03-22',
    'reajuste-faixa-etaria' => '2026-03-25'
];

// Incorpora artigos publicados dinamicamente via CMS (Supabase)
$cmsArticles = supabase_get('blog_posts', [
    'status' => 'eq.publicado',
    'order' => 'published_at.desc'
], 'sitemap_published_posts');

if (is_array($cmsArticles)) {
    foreach ($cmsArticles as $post) {
        $slug = trim($post['slug'] ?? '');
        if ($slug !== '') {
            $dateRaw = $post['updated_at'] ?? $post['published_at'] ?? $today;
            $articleSlugs[$slug] = substr($dateRaw, 0, 10) ?: $today;
        }
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Página Inicial / Landing Page Principal -->
    <url>
        <loc><?= htmlspecialchars($baseUrl) ?>/</loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>

    <!-- Hub de Artigos / Blog Geral -->
    <url>
        <loc><?= htmlspecialchars($baseUrl) ?>/artigos/</loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>

<?php foreach ($articleSlugs as $slug => $lastmod): ?>
    <url>
        <loc><?= htmlspecialchars($baseUrl . '/artigos/' . urlencode($slug)) ?></loc>
        <lastmod><?= htmlspecialchars($lastmod) ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.85</priority>
    </url>
<?php endforeach; ?>

    <!-- Página Institucional: Política de Cookies & Privacidade -->
    <url>
        <loc><?= htmlspecialchars($baseUrl) ?>/politica-de-cookies</loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
</urlset>
