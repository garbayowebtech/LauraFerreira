-- ==============================================================================
-- DRA. LAURA FERREIRA - SCHEMA MULTI-TENANT PARA O BLOG NO SUPABASE
-- Execute este script no SQL Editor do projeto Supabase (mesmo do galeto_picanha).
-- Todas as tabelas são isoladas pelo campo: tenant_id = 'laura_ferreira'.
-- ==============================================================================

-- 1. TABELA DE CATEGORIAS DO BLOG (MULTI-TENANT)
CREATE TABLE IF NOT EXISTS public.blog_categorias (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    tenant_id VARCHAR(50) NOT NULL DEFAULT 'laura_ferreira',
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    descricao TEXT,
    created_at TIMESTAMPTZ DEFAULT now(),
    CONSTRAINT uq_blog_categorias_tenant_slug UNIQUE (tenant_id, slug)
);

CREATE INDEX IF NOT EXISTS idx_blog_categorias_tenant ON public.blog_categorias(tenant_id);

-- Inserir categorias iniciais da Dra. Laura
INSERT INTO public.blog_categorias (tenant_id, nome, slug, descricao) VALUES
('laura_ferreira', 'Direito dos Planos', 'direito-dos-planos', 'Coberturas, negativas, prazos da ANS e reembolso médico'),
('laura_ferreira', 'Medicamentos de Alto Custo', 'medicamentos-alto-custo', 'Fármacos oncológicos, raros, SUS e precedentes judiciais'),
('laura_ferreira', 'Terapias & TEA', 'terapias-tea', 'Autismo, método ABA, fonoaudiologia e sessões multidisciplinares'),
('laura_ferreira', 'Cirurgias & Urgências', 'cirurgias-urgencias', 'Liminares, próteses, órteses OPME e leitos de UTI'),
('laura_ferreira', 'Reajustes & Consumidor', 'reajustes-consumidor', 'Aumentos por faixa etária, 59 anos, sinistralidade e coparticipação')
ON CONFLICT (tenant_id, slug) DO UPDATE SET nome = EXCLUDED.nome;

-- 2. TABELA DE POSTS / ARTIGOS DO BLOG (MULTI-TENANT)
CREATE TABLE IF NOT EXISTS public.blog_posts (
    id UUID DEFAULT gen_random_uuid() PRIMARY KEY,
    tenant_id VARCHAR(50) NOT NULL DEFAULT 'laura_ferreira',
    titulo VARCHAR(300) NOT NULL,
    slug VARCHAR(350) NOT NULL,
    subtitulo TEXT,
    conteudo TEXT NOT NULL,
    imagem_capa TEXT,
    categoria_slug VARCHAR(120),
    tempo_leitura INT DEFAULT 5,
    status VARCHAR(20) DEFAULT 'publicado', -- 'publicado' ou 'rascunho'
    palavras_chave TEXT, -- Tags e termos de busca para recomendação inteligente
    views INT DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT now(),
    updated_at TIMESTAMPTZ DEFAULT now(),
    published_at TIMESTAMPTZ DEFAULT now(),
    CONSTRAINT uq_blog_posts_tenant_slug UNIQUE (tenant_id, slug)
);

-- Migração segura caso a tabela já tenha sido criada:
ALTER TABLE public.blog_posts ADD COLUMN IF NOT EXISTS palavras_chave TEXT;

CREATE INDEX IF NOT EXISTS idx_blog_posts_tenant_status ON public.blog_posts(tenant_id, status);
CREATE INDEX IF NOT EXISTS idx_blog_posts_tenant_published ON public.blog_posts(tenant_id, published_at DESC);
CREATE INDEX IF NOT EXISTS idx_blog_posts_tenant_slug ON public.blog_posts(tenant_id, slug);

-- 3. STORAGE BUCKET PARA IMAGENS DO CMS
INSERT INTO storage.buckets (id, name, public) 
VALUES ('cms-uploads', 'cms-uploads', true)
ON CONFLICT (id) DO NOTHING;

-- 4. POLÍTICAS ROW LEVEL SECURITY (RLS)
ALTER TABLE public.blog_categorias ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.blog_posts ENABLE ROW LEVEL SECURITY;

-- Políticas Categorias
DROP POLICY IF EXISTS "Categorias: leitura pública" ON public.blog_categorias;
CREATE POLICY "Categorias: leitura pública" 
ON public.blog_categorias FOR SELECT 
USING (true);

DROP POLICY IF EXISTS "Categorias: escrita irrestrita/autenticada" ON public.blog_categorias;
CREATE POLICY "Categorias: escrita irrestrita/autenticada" 
ON public.blog_categorias FOR ALL 
USING (true)
WITH CHECK (true);

-- Políticas Posts
DROP POLICY IF EXISTS "Posts: leitura pública de publicados" ON public.blog_posts;
CREATE POLICY "Posts: leitura pública de publicados" 
ON public.blog_posts FOR SELECT 
USING (status = 'publicado');

DROP POLICY IF EXISTS "Posts: escrita irrestrita/autenticada" ON public.blog_posts;
CREATE POLICY "Posts: escrita irrestrita/autenticada" 
ON public.blog_posts FOR ALL 
USING (true)
WITH CHECK (true);

-- Políticas Storage
DROP POLICY IF EXISTS "Storage cms-uploads leitura pública" ON storage.objects;
CREATE POLICY "Storage cms-uploads leitura pública" 
ON storage.objects FOR SELECT 
USING (bucket_id = 'cms-uploads');

DROP POLICY IF EXISTS "Storage cms-uploads escrita pública" ON storage.objects;
CREATE POLICY "Storage cms-uploads escrita pública" 
ON storage.objects FOR INSERT 
WITH CHECK (bucket_id = 'cms-uploads');

DROP POLICY IF EXISTS "Storage cms-uploads update" ON storage.objects;
CREATE POLICY "Storage cms-uploads update" 
ON storage.objects FOR UPDATE 
USING (bucket_id = 'cms-uploads');

-- 5. SEED DOS ARTIGOS INICIAIS DA DRA. LAURA (TENANT 'laura_ferreira')
INSERT INTO public.blog_posts (tenant_id, titulo, slug, subtitulo, conteudo, imagem_capa, categoria_slug, tempo_leitura, status) VALUES
(
    'laura_ferreira',
    'Pagou pelo tratamento? Veja quando há direito ao reembolso!',
    'pagou-pelo-tratamento-reembolso',
    'Em determinadas situações, o plano de saúde pode ser obrigado a ressarcir despesas médicas assumidas pelo próprio paciente.',
    '<p>Quando contratamos um plano de saúde, a expectativa é ter cobertura assistencial nos momentos em que mais precisamos. No entanto, recusas injustificadas ou ausência de profissionais credenciados aptos na rede levam muitos pacientes a custear exames, cirurgias ou internações do próprio bolso.</p><p>Nessas hipóteses, a legislação de saúde suplementar e a jurisprudência dominante reconhecem o direito ao reembolso integral ou parcial dos valores desembolsados.</p><h3>Principais hipóteses de reembolso:</h3><ul><li>Ausência de profissional ou hospital apto no município de residência;</li><li>Urgência ou emergência médica quando não for possível utilizar a rede própria;</li><li>Recusa indevida de cobertura com posterior comprovação de obrigatoriedade.</li></ul>',
    '/assets/artigos/pagou-pelo-tratamento-reembolso.webp',
    'direito-dos-planos',
    5,
    'publicado'
),
(
    'laura_ferreira',
    'Autismo e Planos de Saúde: O Que Você Precisa Saber',
    'autismo-e-planos-de-saude',
    'Entenda os principais direitos das pessoas com Transtorno do Espectro Autista e como agir diante de negativas, limitações e práticas abusivas dos planos.',
    '<p>O tratamento do Transtorno do Espectro Autista (TEA) exige abordagem multidisciplinar intensiva, incluindo Método ABA, fonoaudiologia, terapia ocupacional e psicopedagogia.</p><p>A Resolução Normativa 539/2022 da ANS e a jurisprudência consolidada do Superior Tribunal de Justiça (STJ) pacificaram que as operadoras de saúde não podem impor limite de sessões ou teto temporal para os tratamentos prescritos pelo médico assistente.</p>',
    '/assets/artigos/autismo-e-planos-de-saude.webp',
    'terapias-tea',
    4,
    'publicado'
),
(
    'laura_ferreira',
    'Reajuste de plano de saúde: quando questionar?',
    'reajuste-plano-de-saude-quando-questionar',
    'Saiba quais fatores influenciam os reajustes, as regras impostas pela ANS e pelo Estatuto do Idoso e quando o aumento merece atenção jurídica.',
    '<p>Aumentos abusivos de mensalidade por mudança de faixa etária (notadamente a fatídica faixa dos 59 anos) e reajustes por sinistralidade sem justificativa atuarial clara são causas frequentes de cancelamento forçado de convênios.</p><p>O Poder Judiciário tem anulado aumentos desproporcionais, restituindo as mensalidades ao patamar justo e determinando a devolução das quantias pagas a mais.</p>',
    '/assets/artigos/reajuste-plano-de-saude-quando-questionar.webp',
    'reajustes-consumidor',
    5,
    'publicado'
),
(
    'laura_ferreira',
    'Quando os custos do plano começam a comprometer o tratamento',
    'custos-plano-coparticipacao',
    'Entenda como funcionam as coparticipações, as regras da ANS e por que cobranças excessivas têm sido cada vez mais questionadas judicialmente.',
    '<p>A coparticipação em planos de saúde foi criada com o objetivo de conscientizar o uso dos serviços médicos, mas não pode funcionar como uma barreira que impeça ou inviabilize o acesso à saúde do paciente.</p><p>Cobranças cumulativas que superem a capacidade financeira do beneficiário são consideradas abusivas pelo Código de Defesa do Consumidor.</p>',
    '/assets/artigos/custos-plano-coparticipacao.webp',
    'reajustes-consumidor',
    4,
    'publicado'
),
(
    'laura_ferreira',
    'Plano de saúde negou medicamento de alto custo. O que fazer?',
    'medicamento-alto-custo-o-que-fazer',
    'Saiba o que fazer quando a negativa coloca a continuidade do tratamento em risco e conheça a fundamentação jurídica aplicável.',
    '<p>A prescrição médica é soberana. Nenhum plano de saúde ou órgão público pode substituir a conduta do médico assistente que indicou fármaco especial oncológico, biológico ou imunoterápico indispensável à sobrevida do paciente.</p><p>Com um relatório clínico fundamentado, é possível ingressar com pedido liminar na Justiça para compelir o fornecimento tempestivo do medicamento.</p>',
    '/assets/artigos/medicamento-alto-custo-o-que-fazer.webp',
    'medicamentos-alto-custo',
    4,
    'publicado'
),
(
    'laura_ferreira',
    'Cirurgia urgente ou sem especialista credenciado',
    'cirurgia-urgente-sem-especialista',
    'Conheça as regras para autorização de procedimentos cirúrgicos e o dever do plano de saúde em garantir o atendimento em tempo hábil.',
    '<p>Em situações de urgência e emergência, o tempo de resposta é crucial para evitar danos irreparáveis ou sequelas permanentes ao paciente.</p><p>A operadora é obrigada a fornecer profissional credenciado apto e leito cirúrgico ou, na ausência destes, custear integralmente o procedimento na rede particular não credenciada.</p>',
    '/assets/artigos/cirurgia-urgente-sem-especialista.webp',
    'cirurgias-urgencias',
    5,
    'publicado'
)
ON CONFLICT (tenant_id, slug) DO NOTHING;
