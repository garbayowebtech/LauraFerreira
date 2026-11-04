<?php
/**
 * Script de Seed para popular as 5 categorias e os 6 artigos oficiais
 * no Supabase sob o tenant 'laura_ferreira'.
 */
require_once __DIR__ . '/../php/supabase.php';

echo "=== INICIANDO SEED SUPABASE (TENANT: " . TENANT_ID . ") ===\n";

// 1. POPULAR CATEGORIAS
$categories = [
    [
        'tenant_id' => TENANT_ID,
        'nome' => 'Direito dos Planos',
        'slug' => 'direito-dos-planos',
        'descricao' => 'Coberturas, negativas, prazos da ANS e reembolso médico'
    ],
    [
        'tenant_id' => TENANT_ID,
        'nome' => 'Medicamentos de Alto Custo',
        'slug' => 'medicamentos-alto-custo',
        'descricao' => 'Fármacos oncológicos, raros, SUS e precedentes judiciais'
    ],
    [
        'tenant_id' => TENANT_ID,
        'nome' => 'Terapias & TEA',
        'slug' => 'terapias-tea',
        'descricao' => 'Autismo, método ABA, fonoaudiologia e sessões multidisciplinares'
    ],
    [
        'tenant_id' => TENANT_ID,
        'nome' => 'Cirurgias & Urgências',
        'slug' => 'cirurgias-urgencias',
        'descricao' => 'Liminares, próteses, órteses OPME e leitos de UTI'
    ],
    [
        'tenant_id' => TENANT_ID,
        'nome' => 'Reajustes & Consumidor',
        'slug' => 'reajustes-consumidor',
        'descricao' => 'Aumentos por faixa etária, 59 anos, sinistralidade e coparticipação'
    ]
];

echo "\nInserindo Categorias...\n";
foreach ($categories as $cat) {
    $existing = supabase_get('blog_categorias', ['slug' => 'eq.' . $cat['slug']]);
    if (empty($existing)) {
        $res = supabase_post('blog_categorias', $cat);
        echo "  + Categoria inserida: {$cat['nome']} (" . ($res !== null ? "OK" : "FALHA") . ")\n";
    } else {
        echo "  = Categoria já existe: {$cat['nome']}\n";
    }
}

// 2. ARTIGOS OFICIAIS DO SITE
$articles = [
    [
        'tenant_id' => TENANT_ID,
        'titulo' => 'Pagou pelo tratamento? Veja quando há direito ao reembolso!',
        'slug' => 'pagou-pelo-tratamento-reembolso',
        'subtitulo' => 'Em determinadas situações, o plano de saúde pode ser obrigado a ressarcir despesas médicas assumidas pelo próprio paciente.',
        'conteudo' => '<p>Quando contratamos um plano de saúde, a expectativa é ter cobertura assistencial nos momentos em que mais precisamos. No entanto, recusas injustificadas ou ausência de profissionais credenciados aptos na rede levam muitos pacientes a custear exames, cirurgias ou internações do próprio bolso.</p><p>Nessas hipóteses, a legislação de saúde suplementar e a jurisprudência dominante reconhecem o direito ao reembolso integral ou parcial dos valores desembolsados.</p><h3>Principais hipóteses de reembolso:</h3><ul><li><strong>Ausência de profissional ou hospital credenciado:</strong> Quando não há médico ou clínica habilitada no município da demanda;</li><li><strong>Urgência ou emergência médica:</strong> Quando o quadro clínico grave inviabilizou a busca da rede própria da operadora;</li><li><strong>Recusa indevida de cobertura:</strong> Quando o plano negou autorização para procedimento coberto por lei, forçando o paciente a pagar.</li></ul><p>A Lei dos Planos de Saúde (Lei nº 9.656/1998, art. 12, VI) estabelece que o reembolso é obrigatório nos casos de urgência ou emergência quando não for possível a utilização dos serviços próprios ou conveniados.</p>',
        'imagem_capa' => '/assets/artigos/pagou-pelo-tratamento-reembolso.webp',
        'categoria_slug' => 'direito-dos-planos',
        'tempo_leitura' => 5,
        'status' => 'publicado',
        'palavras_chave' => 'reembolso plano de saude, despesas medicas, urgencia emergencia, rede credenciada ausente, ressarcimento ans, liminar saude',
        'published_at' => '2026-03-01T10:00:00Z'
    ],
    [
        'tenant_id' => TENANT_ID,
        'titulo' => 'Autismo e Planos de Saúde: O Que Você Precisa Saber',
        'slug' => 'autismo-e-planos-de-saude',
        'subtitulo' => 'Entenda os principais direitos das pessoas com Transtorno do Espectro Autista e como agir diante de negativas, limitações e práticas abusivas dos planos.',
        'conteudo' => '<p>O tratamento do Transtorno do Espectro Autista (TEA) exige abordagem multidisciplinar intensiva, incluindo Método ABA, fonoaudiologia, terapia ocupacional e psicopedagogia.</p><p>A Resolução Normativa 539/2022 da ANS e a jurisprudência consolidada do Superior Tribunal de Justiça (STJ) pacificaram que as operadoras de saúde não podem impor limite de sessões ou teto temporal para os tratamentos prescritos pelo médico assistente.</p><h3>Direitos fundamentais do paciente com TEA:</h3><ul><li><strong>Cobertura ilimitada de terapias:</strong> Não pode haver limitação anual ou semestral de sessões multidisciplinares;</li><li><strong>Métodos específicos indicados pelo médico:</strong> Se o neuropediatra prescrever intervenção pelo método ABA, Denver ou equivalente, o plano deve custear;</li><li><strong>Rede credenciada próxima:</strong> O deslocamento não pode onerar ou prejudicar o desenvolvimento da criança.</li></ul><p>A imposição de limites pelas operadoras é considerada abusiva perante o Código de Defesa do Consumidor e a Lei nº 12.764/2012.</p>',
        'imagem_capa' => '/assets/artigos/autismo-e-planos-de-saude.webp',
        'categoria_slug' => 'terapias-tea',
        'tempo_leitura' => 4,
        'status' => 'publicado',
        'palavras_chave' => 'autismo plano de saude, tea, metodo aba, fonoaudiologia, terapia ocupacional, rol da ans, limite de sessoes, psicopedagogia',
        'published_at' => '2026-03-05T10:00:00Z'
    ],
    [
        'tenant_id' => TENANT_ID,
        'titulo' => 'Reajuste de plano de saúde: quando questionar?',
        'slug' => 'reajuste-plano-de-saude-quando-questionar',
        'subtitulo' => 'Saiba quais fatores influenciam os reajustes, as regras impostas pela ANS e pelo Estatuto do Idoso e quando o aumento merece atenção jurídica.',
        'conteudo' => '<p>Aumentos abusivos de mensalidade por mudança de faixa etária (notadamente a fatídica faixa dos 59 anos) e reajustes por sinistralidade sem justificativa atuarial clara são causas frequentes de cancelamento forçado de convênios.</p><p>O Poder Judiciário tem reiteradamente anulado aumentos desproporcionais, restituindo as mensalidades ao patamar justo e determinando a devolução das quantias pagas a mais nos últimos 3 anos.</p><h3>Situações comuns de abusividade:</h3><ul><li><strong>Aumento aos 59 anos:</strong> Percentuais desproporcionais (superiores a 50% ou 100%) aplicados na véspera de completar 60 anos, visando burlar o Estatuto do Idoso;</li><li><strong>Reajuste por sinistralidade em contratos coletivos:</strong> Índices fixados arbitrariamente sem demonstração contábil do índice de utilização do grupo;</li><li><strong>Acúmulo de reajustes:</strong> Aplicação simultânea de índices anuais e etários gerando onerosidade excessiva ao consumidor.</li></ul>',
        'imagem_capa' => '/assets/artigos/reajuste-plano-de-saude-quando-questionar.webp',
        'categoria_slug' => 'reajustes-consumidor',
        'tempo_leitura' => 5,
        'status' => 'publicado',
        'palavras_chave' => 'reajuste abusivo plano de saude, aumento 59 anos, faixa etaria, sinistralidade, estatuto do idoso, revisao de contrato, ans',
        'published_at' => '2026-03-08T10:00:00Z'
    ],
    [
        'tenant_id' => TENANT_ID,
        'titulo' => 'Quando os custos do plano começam a comprometer o tratamento',
        'slug' => 'custos-plano-coparticipacao',
        'subtitulo' => 'Entenda como funcionam as coparticipações, as regras da ANS e por que cobranças excessivas têm sido cada vez mais questionadas judicialmente.',
        'conteudo' => '<p>A coparticipação em planos de saúde foi criada com o objetivo de conscientizar o uso dos serviços médicos, mas não pode funcionar como uma barreira financeira intransponível que impeça o acesso à saúde do paciente.</p><p>Cobranças cumulativas que superem a capacidade financeira do beneficiário, especialmente em tratamentos continuados (como quimioterapia, hemodiálise e terapias infantis), são consideradas abusivas pelo Código de Defesa do Consumidor.</p><h3>Parâmetros da jurisprudência e da ANS:</h3><ul><li>A coparticipação não pode atingir valores que desvirtuem a finalidade do contrato assistencial;</li><li>É vedada a fixação de coparticipação que inviabilize tratamentos contínuos de doenças crônicas ou graves;</li><li>O beneficiário tem direito à informação clara prévia sobre percentuais e tetos mensais máximos de desconto.</li></ul>',
        'imagem_capa' => '/assets/artigos/custos-plano-coparticipacao.webp',
        'categoria_slug' => 'reajustes-consumidor',
        'tempo_leitura' => 4,
        'status' => 'publicado',
        'palavras_chave' => 'coparticipacao plano de saude, custos excessivos, limite percentual ans, terapias continuadas, doenca cronica, direito do consumidor',
        'published_at' => '2026-03-12T10:00:00Z'
    ],
    [
        'tenant_id' => TENANT_ID,
        'titulo' => 'Plano de saúde negou medicamento de alto custo. O que fazer?',
        'slug' => 'medicamento-alto-custo-o-que-fazer',
        'subtitulo' => 'Saiba o que fazer quando a negativa coloca o sucesso do tratamento em risco e conheça a jurisprudência que garante o fornecimento imediato.',
        'conteudo' => '<p>A prescrição médica é soberana. Nenhum plano de saúde ou órgão público pode substituir a conduta do médico assistente que indicou fármaco especial oncológico, biológico ou imunoterápico indispensável à sobrevida ou estabilidade clínica do paciente.</p><p>Com um relatório clínico fundamentado, é possível ingressar com ação judicial com pedido de liminar para compelir o fornecimento tempestivo do medicamento pelo plano ou pelo Estado (SUS).</p><h3>Por que a negativa do plano costuma ser ilegítima?</h3><ul><li><strong>Súmula do STJ e Tribunais Estaduais:</strong> Havendo indicação médica para doença coberta, o plano não pode escolher a modalidade de tratamento ou o medicamento ministrado;</li><li><strong>Rol da ANS:</strong> A ausência no rol de procedimentos da ANS não pode servir de pretexto para negar fármaco com registro na ANVISA e eficácia comprovada;</li><li><strong>Urgência no início do tratamento:</strong> Em enfermidades progressivas, a espera da via administrativa pode acarretar danos irreversíveis à saúde.</li></ul>',
        'imagem_capa' => '/assets/artigos/medicamento-alto-custo-o-que-fazer.webp',
        'categoria_slug' => 'medicamentos-alto-custo',
        'tempo_leitura' => 4,
        'status' => 'publicado',
        'palavras_chave' => 'medicamento de alto custo, negativa de remedio, quimioterapia, imunoterapia, rol ans exemplificativo, liminar judicial saude',
        'published_at' => '2026-03-15T10:00:00Z'
    ],
    [
        'tenant_id' => TENANT_ID,
        'titulo' => 'Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?',
        'slug' => 'cirurgia-urgente-sem-especialista',
        'subtitulo' => 'Entenda quais são os seus direitos como paciente e saiba como a Justiça determina o custeio em hospitais e médicos particulares.',
        'conteudo' => '<p>Em situações de urgência e emergência cirúrgica, o tempo de resposta é crucial para evitar danos irreparáveis ou sequelas permanentes ao paciente.</p><p>A operadora é obrigada por lei a fornecer profissional credenciado apto e leito cirúrgico ou, na ausência destes na região, custear integralmente o procedimento na rede particular não credenciada.</p><h3>Deveres da operadora de saúde:</h3><ul><li><strong>Garantia de atendimento:</strong> Se não há especialista disponível nos prazos máximos da ANS, o plano deve indicar ou custear serviço fora da rede;</li><li><strong>Cobertura de materiais cirúrgicos:</strong> Próteses, órteses e materiais especiais (OPME) ligados ao ato cirúrgico não podem ser negados;</li><li><strong>Urgência reconhecida:</strong> Em risco de morte ou lesão irreparável, a autorização deve ser imediata.</li></ul>',
        'imagem_capa' => '/assets/artigos/cirurgia-urgente-sem-especialista.webp',
        'categoria_slug' => 'cirurgias-urgencias',
        'tempo_leitura' => 4,
        'status' => 'publicado',
        'palavras_chave' => 'cirurgia urgente, falta de especialista credenciado, hospital particular custeado pelo plano, liminar de cirurgia, opme protese',
        'published_at' => '2026-03-18T10:00:00Z'
    ]
];

echo "\nInserindo Artigos...\n";
// Verifica se coluna palavras_chave existe
$hasKeywordsCol = false;
$testCol = supabase_request("rest/v1/blog_posts?select=id,palavras_chave&limit=1", 'GET');
if ($testCol !== null) {
    $hasKeywordsCol = true;
    echo "  * Coluna palavras_chave detectada no Supabase!\n";
} else {
    echo "  * Coluna palavras_chave ainda não existe na tabela. Inserindo sem ela por enquanto.\n";
}

foreach ($articles as $art) {
    $payload = $art;
    if (!$hasKeywordsCol) {
        unset($payload['palavras_chave']);
    }

    $existing = supabase_get('blog_posts', ['slug' => 'eq.' . $art['slug']]);
    if (empty($existing)) {
        $res = supabase_post('blog_posts', $payload);
        echo "  + Artigo inserido: {$art['titulo']} (" . ($res !== null ? "OK" : "FALHA") . ")\n";
    } else {
        echo "  = Artigo já existe: {$art['titulo']}\n";
    }
}

echo "\n=== SEED CONCLUÍDO COM SUCESSO! ===\n";
