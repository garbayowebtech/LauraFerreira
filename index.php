<?php
/**
 * DRA. LAURA FERREIRA | DIREITO DA SAÚDE
 * Landing Page Principal - SEO Técnico & SSR
 */

$pageTitle = "Dra. Laura Ferreira | Advogada Especialista em Direito da Saúde • Rio de Janeiro, Brasil e Exterior";
$pageDescription = "Defesa especializada contra negativas de planos de saúde, obtenção de medicamentos de alto custo pelo SUS/planos e ações de erro médico. Atendimento humanizado em todo o Brasil e no exterior.";
$pageKeywords = "advogada direito da saúde, direito da saúde rio de janeiro, liminar plano de saúde, negativa de cirurgia plano, medicamento alto custo SUS, erro médico indenização, tratamento autismo ABA plano, Dra Laura Ferreira advocacia";
$canonicalUrl = "https://lauraferreira.adv.br/";
$ogImage = "https://lauraferreira.adv.br/assets/logo_1.png";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Schema.org FAQPage para Rich Snippets nos Resultados de Busca -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "O plano de saúde negou minha cirurgia ou exame. O que fazer imediatamente?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A primeira providência é solicitar ao plano de saúde a negativa formal por escrito, com a justificativa da recusa, pois esse é um direito do paciente. É importante saber que nem toda negativa de cobertura é legítima. Dependendo das circunstâncias, ela poderá ser contestada administrativa ou judicialmente, inclusive com pedido de liminar em situações de urgência. A orientação de um advogado com atuação em Direito da Saúde é importante para avaliar a legalidade da negativa e identificar as medidas cabíveis."
      }
    },
    {
      "@type": "Question",
      "name": "Quanto tempo demora para sair uma decisão liminar na área da saúde?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Em situações de urgência, os pedidos de liminar recebem tratamento prioritário pelo Judiciário, podendo ser apreciados logo no início do processo. Em casos de risco iminente à saúde ou à vida, também é possível recorrer ao Plantão Judiciário, inclusive durante noites, fins de semana e feriados. Por isso, a agilidade na preparação da ação é fundamental. Após a análise jurídica e o recebimento da documentação necessária, o pedido pode ser apresentado imediatamente, conforme a urgência e as particularidades do caso."
      }
    },
    {
      "@type": "Question",
      "name": "O plano pode se recusar a cobrir medicamento por estar fora do Rol da ANS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Não de forma absoluta. A Lei nº 14.454/2022 prevê a possibilidade de cobertura de tratamentos e medicamentos não incluídos no Rol da ANS, desde que atendidos determinados requisitos legais. O médico assistente é o profissional responsável pela indicação do tratamento mais adequado ao paciente. Por isso, a operadora não pode afastar essa indicação de maneira arbitrária, sendo necessária uma análise individualizada para verificar a legalidade da negativa."
      }
    },
    {
      "@type": "Question",
      "name": "O plano pode limitar as sessões de terapia para crianças com Autismo (TEA)?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Não. A Resolução Normativa nº 541 da ANS afastou os limites de sessões com psicólogos, fonoaudiólogos, terapeutas ocupacionais e fisioterapeutas para pacientes com TEA ou outros transtornos globais do desenvolvimento. Assim, a imposição de um limite numérico de sessões para essas terapias é abusiva e pode ser contestada."
      }
    },
    {
      "@type": "Question",
      "name": "Como conseguir medicamentos de alto custo pelo SUS?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "O fornecimento de medicamentos de alto custo pelo SUS pode ser solicitado administrativamente e, em determinadas situações, pela via judicial. Mesmo quando o medicamento não integra a lista de fornecimento do SUS, a Justiça admite sua concessão em situações excepcionais, conforme os critérios estabelecidos pelo STF e pelo STJ. A análise da prescrição médica, da situação do paciente e dos requisitos legais é fundamental para identificar as medidas cabíveis."
      }
    },
    {
      "@type": "Question",
      "name": "Moro fora do Rio de Janeiro ou no exterior. Como funciona o atendimento on-line?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A Dra. Laura Ferreira atende clientes em todo o Brasil e no exterior, em demandas relacionadas ao Direito da Saúde brasileiro, por meio do WhatsApp e de videoconferências. Com os processos judiciais eletrônicos, a documentação pode ser enviada digitalmente, assim como a assinatura de procurações e contratos, permitindo a condução das demandas à distância, com praticidade e segurança."
      }
    }
  ]
}
</script>

<!-- ==============================================================================
     SEÇÃO 1: HERO (CONFORME SOLICITADO: FUNDO NEUTRO JUSTIÇA + FOTO DIREITA + COPY ESQUERDA)
     ============================================================================== -->
<section class="hero-section" id="hero">
    <!-- Imagem de Fundo Neutra que Remete a Direito & Justiça -->
    <div class="hero-bg-container">
        <img src="/assets/hero-bg.webp" alt="Interior arquitetônico clássico de tribunal de justiça com balança ao fundo" class="hero-bg-img" width="1920" height="1080" fetchpriority="high" decoding="async">
        <div class="hero-overlay"></div>
    </div>

    <div class="container">
        <div class="hero-grid">
            
            <!-- Lado Esquerdo: Frases de Impacto & Hero Content -->
            <div class="hero-content reveal active">
                <h1 class="hero-title">
                    A sua saúde merece atenção. <span class="highlight-terracotta">Os seus direitos, também.</span>
                </h1>

                <p class="hero-subtitle">
                    Atuação em Direito da Saúde, com orientação jurídica individualizada e compromisso com cada demanda.
                </p>

                <!-- Indicadores de Credibilidade (Oculto conforme solicitado) -->
                <div class="hero-stats-row" style="display: none;" aria-hidden="true">
                    <div class="hero-stat-item">
                        <span class="stat-number">+500</span>
                        <span class="stat-label">Casos e situações analisadas com foco exclusivo na saúde</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="stat-number">Especializada</span>
                        <span class="stat-label">Atuação dedicada em Direito da Saúde</span>
                    </div>
                    <div class="hero-stat-item">
                        <span class="stat-number">Nacional &amp; Internacional</span>
                        <span class="stat-label">Atuação on-line em todo o Brasil e no exterior</span>
                    </div>
                </div>
            </div>

            <!-- Lado Direito: Foto da Advogada ocupando mesma proporção (50%) e vindo da base da seção -->
            <div class="hero-visual-col reveal active">
                <div class="hero-image-wrapper">
                    <div class="hero-image-frame">
                        <img src="/assets/laura_1.webp" alt="Foto da Dra. Laura Ferreira, advogada especialista em Direito da Saúde" class="hero-lawyer-img" width="500" height="500" fetchpriority="high" decoding="async">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 2: TRUST BAR / ÉTICA & CREDIBILIDADE
     ============================================================================== -->
<section class="trust-bar">
    <div class="container">
        <div class="trust-bar-grid">
            <div class="trust-item">
                <div class="trust-item-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div class="trust-item-text">
                    <strong>Sigilo Profissional Absoluto</strong>
                    <span>Proteção rigorosa de dados de saúde</span>
                </div>
            </div>

            <div class="trust-item">
                <div class="trust-item-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="trust-item-text">
                    <strong>Atendimento Nacional e Internacional</strong>
                    <span>Atuação em todo o Brasil e exterior 100% on-line</span>
                </div>
            </div>

            <div class="trust-item">
                <div class="trust-item-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <div class="trust-item-text">
                    <strong>Foco Exclusivo na Saúde</strong>
                    <span>Especialização técnica aprofundada</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 3: ÁREAS DE ATUAÇÃO ESPECIALIZADAS (6 CARDS INTERATIVOS)
     ============================================================================== -->
<section class="section section-deco-blue" id="areas">
    <div class="container">
        <div class="section-header reveal">
            <span class="badge badge-terracotta section-tag">Especialidades Jurídicas</span>
            <h2>Como Posso Proteger o Seu Direito à Saúde?</h2>
            <p>
                Casos que envolvem a saúde exigem conhecimento técnico apurado da legislação sanitária, das resoluções da ANS e do Código de Defesa do Consumidor. Conheça as principais demandas atendidas:
            </p>
        </div>

        <div class="areas-grid">
            
            <!-- Card 1: Atuação Administrativa e Extrajudicial -->
            <article class="area-card reveal">
                <div class="area-icon-box">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6"/><path d="M9 16h4"/></svg>
                </div>
                <h3 class="area-card-title">Atuação Administrativa e Extrajudicial</h3>
                <p class="area-card-desc">
                    Condução de demandas administrativas junto aos planos de saúde e hospitais, com atuação direta na resolução de pendências, solicitações de cobertura e negativas de atendimento.
                </p>
                <div class="area-bullet-list">
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Reclamações na ANS e nas ouvidorias dos planos de saúde</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Contestação administrativa de negativas de cobertura e reembolso</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Tratativas com operadoras e hospitais para autorização de cirurgias, medicamentos e tratamentos</span>
                    </div>
                </div>
                <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Gostaria%20de%20atendimento%20administrativo%20ou%20extrajudicial%20relacionado%20ao%20meu%20plano%20de%20sa%C3%BAde." target="_blank" rel="noopener noreferrer" class="area-card-cta">
                    <span>Solicitar atendimento</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </article>

            <!-- Card 2: Negativa de Cirurgias, Próteses e Internações -->
            <article class="area-card reveal">
                <div class="area-icon-box">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
                </div>
                <h3 class="area-card-title">Negativa de Cirurgias, Próteses e Internações</h3>
                <p class="area-card-desc">
                    Atuação imediata em casos de urgências e emergências e contra negativas abusivas de planos de saúde envolvendo cirurgias, internações em UTI/CTI, próteses e materiais cirúrgicos especiais (OPME).
                </p>
                <div class="area-bullet-list">
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Ajuizamento de ações com pedido de liminar em situações de urgência</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Cobertura de próteses, órteses, stents e materiais cirúrgicos</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Negativas de internação e ausência de leitos na rede credenciada</span>
                    </div>
                </div>
                <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Meu%20plano%20de%20sa%C3%BAde%20negou%20uma%20cirurgia%2Fexame.%20Preciso%20de%20ajuda." target="_blank" rel="noopener noreferrer" class="area-card-cta">
                    <span>Solicitar atendimento sobre negativas</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </article>

            <!-- Card 3: Medicamentos de Alto Custo (Planos e SUS) -->
            <article class="area-card reveal">
                <div class="area-icon-box">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.5 20.5L3.5 13.5a4.95 4.95 0 0 1 7-7l7 7a4.95 4.95 0 0 1-7 7z"/><line x1="8.5" y1="8.5" x2="15.5" y2="15.5"/></svg>
                </div>
                <h3 class="area-card-title">Medicamentos de Alto Custo (Planos e SUS)</h3>
                <p class="area-card-desc">
                    Atuação em casos de negativa de medicamentos/tratamentos para doenças graves, crônicas, raras e oncológicas, tanto pelos planos de saúde quanto pelo SUS.
                </p>
                <div class="area-bullet-list">
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Medicamentos não previstos no rol da ANS</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Ações contra o Estado, municípios e planos de saúde para fornecimento de medicamentos</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Tratamentos oncológicos, imunobiológicos e canabidiol medicinal</span>
                    </div>
                </div>
                <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Preciso%20de%20aux%C3%ADlio%20para%20obter%20um%20medicamento%20de%20alto%20custo." target="_blank" rel="noopener noreferrer" class="area-card-cta">
                    <span>Solicitar atendimento sobre medicamentos de alto custo</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </article>

            <!-- Card 4: Tratamento para Autismo (TEA) -->
            <article class="area-card reveal">
                <div class="area-icon-box">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <h3 class="area-card-title">Terapias para Autismo (TEA) e Neurodivergência</h3>
                <p class="area-card-desc">
                    Obrigatoriedade de cobertura multidisciplinar sem limite de sessões para o desenvolvimento neuropsicomotor da criança com TEA.
                </p>
                <div class="area-bullet-list">
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Método ABA, Fonoaudiologia e Terapia Ocupacional</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Questionamento de limitação abusiva de sessões</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Reembolso integral quando não houver rede apta</span>
                    </div>
                </div>
                <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Gostaria%20de%20orienta%C3%A7%C3%A3o%20sobre%20cobertura%20de%20terapias%20para%20Autismo%20%28TEA%29." target="_blank" rel="noopener noreferrer" class="area-card-cta">
                    <span>Consultar Terapias TEA</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </article>

            <!-- Card 5: Erro Médico, Odontológico e Hospitalar -->
            <article class="area-card reveal">
                <div class="area-icon-box">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg>
                </div>
                <h3 class="area-card-title">Erro Médico, Odontológico e Hospitalar</h3>
                <p class="area-card-desc">
                    Atuação em casos de falhas na assistência médica, odontológica e hospitalar, envolvendo negligência, imprudência ou imperícia em cirurgias, partos, procedimentos estéticos, diagnósticos, tratamentos e demais situações.
                </p>
                <div class="area-bullet-list">
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Indenização por danos morais, materiais e estéticos</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Análise técnica aprofundada de prontuários e toda a documentação médica</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Responsabilização por falhas na assistência envolvendo casos complexos e sensíveis</span>
                    </div>
                </div>
                <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Gostaria%20de%20analisar%20um%20poss%C3%ADvel%20caso%20de%20erro%20m%C3%A9dico." target="_blank" rel="noopener noreferrer" class="area-card-cta">
                    <span>Solicitar atendimento sobre erro médico</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </article>

            <!-- Card 6: Reajustes Abusivos de Planos de Saúde -->
            <article class="area-card reveal">
                <div class="area-icon-box">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                </div>
                <h3 class="area-card-title">Reajustes Abusivos de Planos de Saúde</h3>
                <p class="area-card-desc">
                    Análise e revisão de reajustes excessivos por faixa etária, especialmente aos 59 anos, aumentos por sinistralidade e irregularidades em planos coletivos e falsos coletivos.
                </p>
                <div class="area-bullet-list">
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Revisão de reajustes e cobranças potencialmente abusivas</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Restituição de valores pagos indevidamente</span>
                    </div>
                    <div class="area-bullet-item">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        <span>Contestação de cancelamentos unilaterais de planos de saúde</span>
                    </div>
                </div>
                <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Sofri%20um%20reajuste%20abusivo%20no%20meu%20plano%20de%20sa%C3%BAde." target="_blank" rel="noopener noreferrer" class="area-card-cta">
                    <span>Solicitar atendimento sobre reajuste de plano de saúde</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </article>

        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 4: TRIAGEM INTERATIVA DE CASOS (ASSISTENTE RÁPIDO DE CONVERSÃO)
     ============================================================================== -->
<section class="section triage-section" id="triagem">
    <div class="container">
        <div class="section-header reveal" style="margin-bottom: 2rem;">
            <span class="badge badge-ivory section-tag">Triagem Rápida & Sigilosa</span>
            <h2 style="color: var(--color-white);">Não sabe como agir diante de um problema com a sua saúde?</h2>
            <p style="color: #D1D5DB;">
                Responda algumas perguntas em menos de 1 minuto para uma avaliação do seu caso.
            </p>
        </div>

        <div class="triage-box reveal">
            <!-- Indicador de 4 Etapas com Nomes -->
            <div class="triage-steps-indicator" id="triageIndicatorBar">
                <div class="step-indicator-wrapper">
                    <div class="step-indicator-item active" id="stepInd1">1</div>
                    <span class="step-indicator-label">Situação</span>
                </div>
                <div class="step-indicator-wrapper">
                    <div class="step-indicator-item" id="stepInd2">2</div>
                    <span class="step-indicator-label">Paciente</span>
                </div>
                <div class="step-indicator-wrapper">
                    <div class="step-indicator-item" id="stepInd3">3</div>
                    <span class="step-indicator-label">Urgência</span>
                </div>
                <div class="step-indicator-wrapper">
                    <div class="step-indicator-item" id="stepInd4">4</div>
                    <span class="step-indicator-label">Diagnóstico</span>
                </div>
            </div>

            <!-- PASSO 1: Tipo de Problema -->
            <div class="triage-step-content active" id="triageStep1">
                <h3 style="color: var(--color-white); font-size: 1.35rem; margin-bottom: 0.5rem; text-align: center;">
                    Qual situação melhor descreve a sua necessidade atual?
                </h3>
                <p style="color: #9CA3AF; text-align: center; font-size: 0.9rem;">
                    Clique na opção correspondente para avançar automaticamente:
                </p>

                <div class="triage-options-grid">
                    <button type="button" class="triage-option-btn" data-value="ajuda-plano-saude" data-allow-high-urgency="true">
                        <div class="triage-option-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6"/><path d="M9 16h4"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 0.95rem;">Preciso de ajuda com meu plano de saúde</strong>
                            <span style="font-size: 0.8rem; color: #9CA3AF;">Reclamações na ANS, contestação de negativas e contato direto com planos de saúde e hospitais para solicitações e autorizações.</span>
                        </div>
                    </button>

                    <button type="button" class="triage-option-btn" data-value="negativa-cirurgia-exame" data-allow-high-urgency="true">
                        <div class="triage-option-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v4"/><path d="M7 11h4"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 0.95rem;">Meu plano negou cirurgia, exame ou internação</strong>
                            <span style="font-size: 0.8rem; color: #9CA3AF;">Cirurgias, CTI/UTI, próteses, materiais cirúrgicos ou home care negados.</span>
                        </div>
                    </button>

                    <button type="button" class="triage-option-btn" data-value="medicamento-alto-custo" data-allow-high-urgency="true">
                        <div class="triage-option-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 20.5L3.5 13.5a4.95 4.95 0 0 1 7-7l7 7a4.95 4.95 0 0 1-7 7z"/><line x1="8.5" y1="8.5" x2="15.5" y2="15.5"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 0.95rem;">Meu medicamento de alto custo foi negado</strong>
                            <span style="font-size: 0.8rem; color: #9CA3AF;">Medicamentos oncológicos, imunobiológicos ou para doenças raras e crônicas (plano de saúde ou SUS).</span>
                        </div>
                    </button>

                    <button type="button" class="triage-option-btn" data-value="autismo-terapias" data-allow-high-urgency="true">
                        <div class="triage-option-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 0.95rem;">Limitação de terapias para autismo (TEA)</strong>
                            <span style="font-size: 0.8rem; color: #9CA3AF;">Negativas, limitações ou interrupções de tratamentos multidisciplinares (ABA, fonoaudiologia, terapia ocupacional, entre outros).</span>
                        </div>
                    </button>

                    <button type="button" class="triage-option-btn" data-value="erro-medico" data-allow-high-urgency="true">
                        <div class="triage-option-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M3.22 12H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 0.95rem;">Erro médico ou odontológico</strong>
                            <span style="font-size: 0.8rem; color: #9CA3AF;">Danos corporais, diagnósticos tardios ou incorretos, falhas hospitalares, sequelas graves e óbito.</span>
                        </div>
                    </button>

                    <button type="button" class="triage-option-btn" data-value="reajuste-abusivo" data-allow-high-urgency="true">
                        <div class="triage-option-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 0.95rem;">A mensalidade do meu plano aumentou muito</strong>
                            <span style="font-size: 0.8rem; color: #9CA3AF;">Reajustes aos 59 anos, planos coletivos, aumentos por sinistralidade e cancelamentos indevidos.</span>
                        </div>
                    </button>
                </div>

                <div class="triage-nav-buttons triage-nav-step1">
                    <button type="button" class="btn btn-primary" id="triageNext1" disabled>
                        <span>Avançar para Dados do Paciente</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- PASSO 2: Dados do Paciente (Nome e Idade) -->
            <div class="triage-step-content" id="triageStep2">
                <h3 style="color: var(--color-white); font-size: 1.35rem; margin-bottom: 0.5rem; text-align: center;">
                    Quem é o paciente que necessita do atendimento?
                </h3>
                <p style="color: #9CA3AF; text-align: center; font-size: 0.9rem; max-width: 600px; margin: 0 auto 1.5rem auto;">
                    Esses dados auxiliam na individualização jurídica e na análise prévia de prioridades legais:
                </p>

                <div class="triage-patient-card">
                    <div class="triage-inputs-grid">
                        <div class="triage-field-group">
                            <label for="triagePatientName" class="triage-field-label">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <span>Nome Completo do Paciente *</span>
                            </label>
                            <input type="text" id="triagePatientName" class="triage-input" placeholder="Ex: Maria de Fátima Silva" autocomplete="name">
                            <small class="triage-field-hint">Pode ser o seu nome ou o de um familiar/dependente.</small>
                        </div>

                        <div class="triage-field-group">
                            <label for="triagePatientAge" class="triage-field-label">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="18" y2="10"/></svg>
                                <span>Idade do Paciente *</span>
                            </label>
                            <input type="text" id="triagePatientAge" class="triage-input" placeholder="Ex: 58 anos (ou 6 anos, 8 meses)">
                            <small class="triage-field-hint">A idade é essencial para prioridades processuais.</small>
                        </div>

                        <div class="triage-field-group">
                            <label for="triagePatientPhone" class="triage-field-label">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                                <span>WhatsApp / Telefone *</span>
                            </label>
                            <input type="tel" id="triagePatientPhone" class="triage-input" placeholder="(21) 99999-9999" maxlength="15" autocomplete="tel">
                            <small class="triage-field-hint">Obrigatório. Para retorno imediato da Dra. Laura e equipe.</small>
                        </div>

                        <div class="triage-field-group">
                            <label for="triagePatientEmail" class="triage-field-label">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <span>E-mail <span style="font-weight: 400; font-size: 0.8em; color: #9CA3AF;">(Opcional)</span></span>
                            </label>
                            <input type="email" id="triagePatientEmail" class="triage-input" placeholder="seuemail@exemplo.com" autocomplete="email">
                            <small class="triage-field-hint">Opcional. Para envio de cópia das orientações preliminares.</small>
                        </div>
                    </div>

                    <div id="triagePatientValidationMsg" class="triage-validation-alert" style="display: none;">
                        Por favor, informe os dados solicitados para prosseguir.
                    </div>

                    <div class="triage-privacy-notice">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span>Seus dados são confidenciais e protegidos sob sigilo profissional da advocacia e LGPD.</span>
                    </div>
                </div>

                <div class="triage-nav-buttons">
                    <button type="button" class="btn btn-outline-white btn-sm" id="triagePrev2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        <span>Voltar para Situação</span>
                    </button>
                    <button type="button" class="btn btn-primary" id="triageNext2">
                        <span>Avançar para Nível de Urgência</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- PASSO 3: Urgência do Caso -->
            <div class="triage-step-content" id="triageStep3">
                <h3 style="color: var(--color-white); font-size: 1.35rem; margin-bottom: 0.5rem; text-align: center;">
                    Qual é o nível de urgência da situação?
                </h3>
                <p style="color: #9CA3AF; text-align: center; font-size: 0.9rem;">
                    Selecione para avançar automaticamente para o diagnóstico preliminar:
                </p>

                <div class="triage-options-grid triage-urgency-grid">
                    <!-- Opção 1: ALTÍSSIMA URGÊNCIA -->
                    <button type="button" class="triage-option-btn triage-urgency-btn" id="optAltissimaUrgencia" data-value="urgente-imediato">
                        <div class="triage-option-icon" style="color: #EF4444; background: rgba(239, 68, 68, 0.2);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                <strong class="option-text-main" style="font-size: 1rem; color: #FCA5A5;">Altíssima Urgência</strong>
                                <span class="badge" style="background: rgba(181, 161, 136, 0.20); color: #F6F5F0; font-size: 0.7rem; padding: 2px 8px; border: 1px solid rgba(181, 161, 136, 0.45);">Risco de vida / Intervenção imediata</span>
                            </div>
                            <span style="font-size: 0.825rem; color: #D1D5DB; display: block; margin-top: 4px;">Internação em UTI/CTI, cirurgia emergencial ou suspensão abrupta de medicação vital</span>
                        </div>
                    </button>

                    <!-- Opção 2: URGENTE (Disponível sempre) -->
                    <button type="button" class="triage-option-btn triage-urgency-btn" id="optUrgente" data-value="urgente-48h">
                        <div class="triage-option-icon" style="color: #F59E0B; background: rgba(245, 158, 11, 0.2);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 1rem; color: #FCD34D;">Urgente (Prazo nos próximos dias / Procedimento marcado)</strong>
                            <span style="font-size: 0.825rem; color: #D1D5DB; display: block; margin-top: 4px;">Receituário com data limite, exame diagnóstico pré-operatório ou cirurgia eletiva agendada</span>
                        </div>
                    </button>

                    <!-- Opção 3: ORIENTAÇÃO PREVENTIVA (Disponível sempre) -->
                    <button type="button" class="triage-option-btn triage-urgency-btn" id="optPreventiva" data-value="orientacao-geral">
                        <div class="triage-option-icon" style="color: #60A5FA; background: rgba(96, 165, 250, 0.2);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                        </div>
                        <div>
                            <strong class="option-text-main" style="display: block; font-size: 1rem; color: #93C5FD;">Orientação Preventiva / Dúvida Jurídica</strong>
                            <span style="font-size: 0.825rem; color: #D1D5DB; display: block; margin-top: 4px;">Revisão contratual, contestação de reajuste de mensalidade ou planejamento de ação futura</span>
                        </div>
                    </button>
                </div>

                <div class="triage-nav-buttons">
                    <button type="button" class="btn btn-outline-white btn-sm" id="triagePrev3">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        <span>Voltar para Paciente</span>
                    </button>
                    <button type="button" class="btn btn-primary" id="triageNext3" disabled>
                        <span>Ver Diagnóstico e Documentos</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- PASSO 4: Diagnóstico Imediato, Checklist & Contato Direto -->
            <div class="triage-step-content" id="triageStep4">
                <div class="triage-result-container">
                    <div class="triage-result-header">
                        <div class="triage-success-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        <h3 style="color: var(--color-white); font-size: 1.45rem; margin-bottom: 0.35rem;">
                            Pré-Avaliação Concluída!
                        </h3>
                        <p style="color: #D1D5DB; font-size: 0.95rem;">
                            Análise prévia estruturada para o paciente <strong id="triageSummaryPatientLabel" style="color: var(--color-white);">-</strong>.
                        </p>
                    </div>

                    <!-- Resumo Consolidado do Caso -->
                    <div class="triage-summary-card">
                        <div class="triage-summary-row">
                            <span class="triage-summary-label">Paciente:</span>
                            <strong id="triageSummaryPatientName" class="triage-summary-val">-</strong>
                        </div>
                        <div class="triage-summary-row">
                            <span class="triage-summary-label">Idade:</span>
                            <strong id="triageSummaryPatientAge" class="triage-summary-val">-</strong>
                        </div>
                        <div class="triage-summary-row">
                            <span class="triage-summary-label">Telefone / WhatsApp:</span>
                            <strong id="triageSummaryPatientPhone" class="triage-summary-val">-</strong>
                        </div>
                        <div class="triage-summary-row" id="triageSummaryEmailRow" style="display: none;">
                            <span class="triage-summary-label">E-mail:</span>
                            <strong id="triageSummaryPatientEmail" class="triage-summary-val">-</strong>
                        </div>
                        <div class="triage-summary-row">
                            <span class="triage-summary-label">Demanda / Situação:</span>
                            <strong id="triageSummaryIssue" class="triage-summary-val">-</strong>
                        </div>
                        <div class="triage-summary-row">
                            <span class="triage-summary-label">Nível de Urgência:</span>
                            <strong id="triageSummaryUrgency" class="triage-summary-val" style="color: #FCD34D;">-</strong>
                        </div>
                    </div>

                    <!-- Checklist de Documentos Recomendados -->
                    <div class="triage-checklist-card">
                        <h4 style="color: var(--color-white); font-size: 1rem; margin-bottom: 0.35rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#25D366" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            Documentos Recomendados para Agilizar sua Ação:
                        </h4>
                        <p style="color: #9CA3AF; font-size: 0.825rem; margin-bottom: 0.75rem;">
                            Tenha fotos ou arquivos destes itens em mãos para enviar diretamente à Dra. Laura:
                        </p>
                        <ul class="triage-checklist" id="triageChecklist">
                            <!-- Preenchido dinamicamente via JS com base no tipo de caso -->
                        </ul>
                    </div>

                    <!-- Ação Principal: WhatsApp com Caso Pré-Formatado -->
                    <div class="triage-actions-primary">
                        <a href="#" id="triageWhatsappBtn" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-lg" style="width: 100%; max-width: 500px; justify-content: center; box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                            <span>Falar Agora no WhatsApp da Dra. Laura</span>
                        </a>

                        <!-- Alternativa: Para quem não tem WhatsApp aberto no Desktop -->
                        <div class="triage-alt-contact">
                            <button type="button" class="triage-alt-toggle-btn" id="triageAltToggleBtn">
                                <span>Não está com o WhatsApp aberto agora? Deixe seu contato para retorno rápido</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>

                            <form id="triageAltForm" class="triage-alt-form" style="display: none;">
                                <input type="hidden" id="triageHiddenCase" name="triage_case" value="">
                                <div class="triage-alt-fields">
                                    <input type="text" id="triageAltContactName" name="name" class="triage-input-sm" placeholder="Seu nome completo" required>
                                    <input type="tel" id="triageAltContactPhone" name="phone" class="triage-input-sm" placeholder="Seu WhatsApp / Telefone (com DDD)" required>
                                    <input type="email" id="triageAltContactEmail" name="email" class="triage-input-sm" placeholder="Seu e-mail (opcional)">
                                    <button type="submit" class="btn btn-primary btn-sm" id="triageAltSubmitBtn">
                                        <span>Solicitar Contato Prioritário</span>
                                    </button>
                                </div>
                                <div id="triageAltFeedback" style="display: none; margin-top: 0.5rem; font-size: 0.85rem; text-align: center;"></div>
                            </form>
                        </div>

                        <button type="button" class="btn btn-outline-white btn-sm" id="triagePrev4" style="margin-top: 0.75rem;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                            <span>Refazer Pré-Avaliação</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 5: SOBRE A ADVOGADA (DRA. LAURA FERREIRA)
     ============================================================================== -->
<section class="section section-alt about-section" id="sobre">
    <div class="container">
        <div class="about-grid">
            
            <!-- Foto dentro de Moldura Executiva Centralizada no Lado Esquerdo -->
            <div class="about-visual reveal">
                <div class="about-frame-wrapper">
                    <div class="about-frame-accent"></div>
                    <div class="about-frame">
                        <img src="/assets/laura_2.webp" alt="Foto da Dra. Laura Ferreira, advogada especialista em Direito da Saúde" class="about-frame-img" width="1500" height="1500" loading="lazy" decoding="async">
                        <div class="about-frame-caption">
                            <span class="about-caption-name">Dra. Laura Ferreira</span>
                            <span class="about-caption-oab">Direito da Saúde • OAB/RJ 252.550</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conteúdo Textual & Pilares -->
            <div class="about-content reveal">
                <div class="about-badge-wrapper">
                    <span class="badge badge-slate section-tag">Conheça a Advogada</span>
                </div>
                <h2>Dra. Laura Ferreira</h2>
                <div class="about-subtitle-oab">OAB/RJ 252.550</div>
                <h3 style="font-family: var(--font-sans); font-weight: 600; font-size: 1.15rem; color: var(--color-gold-dark); margin-bottom: 1.25rem;">
                    Rigor técnico, compromisso e dedicação à vida.
                </h3>

                <p>
                    O Direito da Saúde vai além das leis e dos processos judiciais. Envolve pessoas em momentos de vulnerabilidade, mães que lutam pelo tratamento de seus filhos e pacientes que não podem esperar. Por trás de cada demanda, existe uma história que merece ser compreendida e tratada com responsabilidade.
                </p>

                <p>
                    A advocacia exige mais do que conhecimento jurídico. Cada caso é conduzido com dedicação, atenção às suas particularidades e compromisso com os interesses de quem confia em seu trabalho.
                </p>

                <p>
                    Com atuação profissional no Rio de Janeiro e atendimento on-line a clientes em todo o Brasil e no exterior, a Dra. Laura Ferreira desenvolve uma advocacia próxima e individualizada, respeitando as necessidades e circunstâncias de cada caso.
                </p>

                <!-- 4 Pilares -->
                <div class="about-pillars-grid">
                    <div class="about-pillar-card">
                        <div class="pillar-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        </div>
                        <h4>Rigor técnico aprofundado</h4>
                        <p>Domínio da legislação, das normas da ANS e da jurisprudência dos tribunais superiores, aliado à análise criteriosa da documentação médica.</p>
                    </div>

                    <div class="about-pillar-card">
                        <div class="pillar-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        </div>
                        <h4>Agilidade em situações de urgência</h4>
                        <p>Atuação prioritária em casos urgentes, com análise criteriosa da documentação e ajuizamento imediato das medidas cabíveis, quando presentes os requisitos legais.</p>
                    </div>

                    <div class="about-pillar-card">
                        <div class="pillar-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </div>
                        <h4>Comunicação clara e transparente</h4>
                        <p>Orientações acessíveis, contato direto e informações sobre o andamento de cada demanda.</p>
                    </div>

                    <div class="about-pillar-card">
                        <div class="pillar-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <h4>Confidencialidade e segurança</h4>
                        <p>Sigilo profissional e tratamento responsável das informações médicas e pessoais.</p>
                    </div>
                </div>

                <div class="about-cta-wrapper" style="margin-top: 2rem;">
                    <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Gostaria%20de%20conversar%20diretamente%20sobre%20meu%20caso." target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        <span>Conversar com a Dra. Laura</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 6: COMO FUNCIONA O ATENDIMENTO (4 PASSOS)
     ============================================================================== -->
<section class="section section-deco-blue deco-cont-bottom" id="como-funciona">
    <!-- Linha Decorativa SVG na Borda Esquerda (Fade no topo e continuidade na base) -->
    <svg class="section-left-line" viewBox="0 0 5 100" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="lineGrad-como-funciona" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#B5A188" stop-opacity="0"/>
                <stop offset="5%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="100%" stop-color="#B5A188" stop-opacity="1"/>
            </linearGradient>
        </defs>
        <rect x="0" y="0" width="100%" height="100%" fill="url(#lineGrad-como-funciona)" />
    </svg>
    <div class="container">
        <div class="section-header reveal">
            <span class="badge badge-terracotta section-tag">Passo a Passo</span>
            <h2>Como Funciona o Nosso Atendimento?</h2>
            <p>
                Entenda as etapas da nossa atuação, desde a análise inicial até a condução da demanda judicial.
            </p>
        </div>

        <div class="steps-grid mobile-carousel" id="carouselSteps">
            
            <div class="step-card reveal">
                <div class="step-top-row">
                    <div class="step-icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    </div>
                    <span class="step-number">01</span>
                </div>
                <h3 class="step-title">Contato inicial e análise da demanda</h3>
                <p class="step-desc">
                    Compreensão da situação apresentada, análise preliminar dos documentos e identificação das necessidades jurídicas do cliente.
                </p>
            </div>

            <div class="step-card reveal">
                <div class="step-top-row">
                    <div class="step-icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <span class="step-number">02</span>
                </div>
                <h3 class="step-title">Assessoria consultiva e atuação administrativa</h3>
                <p class="step-desc">
                    Análise de contratos e documentos, elaboração de requerimentos, notificações e recursos administrativos, além da condução de providências junto aos planos de saúde e hospitais.
                </p>
            </div>

            <div class="step-card reveal">
                <div class="step-top-row">
                    <div class="step-icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                    </div>
                    <span class="step-number">03</span>
                </div>
                <h3 class="step-title">Atuação judicial, quando necessária</h3>
                <p class="step-desc">
                    Não sendo possível solucionar a demanda administrativamente, ou quando a situação exigir intervenção imediata, são analisadas as medidas judiciais cabíveis, incluindo pedidos de tutela de urgência, quando presentes os requisitos legais.
                </p>
            </div>

            <div class="step-card reveal">
                <div class="step-top-row">
                    <div class="step-icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><polyline points="9 15 12 18 19 11"/></svg>
                    </div>
                    <span class="step-number">04</span>
                </div>
                <h3 class="step-title">Acompanhamento processual</h3>
                <p class="step-desc">
                    Condução da demanda judicial, acompanhamento das decisões e adoção das providências processuais cabíveis, com envio de relatórios periódicos para manter o cliente informado sobre o andamento do processo.
                </p>
            </div>

        </div>

        <!-- Indicadores / Dots do carrossel mobile -->
        <div class="carousel-dots" data-target="carouselSteps" aria-label="Navegação das etapas do atendimento">
            <button type="button" class="carousel-dot active" data-index="0" aria-label="Etapa 1"></button>
            <button type="button" class="carousel-dot" data-index="1" aria-label="Etapa 2"></button>
            <button type="button" class="carousel-dot" data-index="2" aria-label="Etapa 3"></button>
            <button type="button" class="carousel-dot" data-index="3" aria-label="Etapa 4"></button>
        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 7: DESTAQUE EDUCATIVO: LIMINAR NA SAÚDE
     ============================================================================== -->
<section class="section section-deco-blue deco-cont-top" style="padding-top: 0;">
    <!-- Linha Decorativa SVG na Borda Esquerda (Continuidade da seção acima e fade suave na base) -->
    <svg class="section-left-line" viewBox="0 0 5 100" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="lineGrad-liminar" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="90%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="100%" stop-color="#B5A188" stop-opacity="0"/>
            </linearGradient>
        </defs>
        <rect x="0" y="0" width="100%" height="100%" fill="url(#lineGrad-liminar)" />
    </svg>
    <div class="container">
        <div class="liminar-box reveal">
            <div class="liminar-grid">
                <div>
                    <span class="urgency-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>A SAÚDE NÃO PODE ESPERAR ANOS NA JUSTIÇA</span>
                    </span>
                    <h2 style="color: var(--color-white); margin-bottom: 1rem; font-size: clamp(1.8rem, 2.8vw, 2.5rem);">
                        O que é uma liminar e como ela pode garantir seu tratamento?
                    </h2>
                    <p style="color: #E2E6EC; font-size: 1.05rem; line-height: 1.7; margin-bottom: 1.25rem;">
                        Em situações de urgência, nem sempre é possível esperar até o fim de um processo judicial. A liminar é uma decisão que pode ser concedida logo no início da ação, permitindo que o paciente tenha acesso ao tratamento necessário antes do julgamento definitivo.
                    </p>
                    <p style="color: #CBD5E1; font-size: 0.98rem; line-height: 1.65; margin-bottom: 1.25rem;">
                        Por meio dela, a Justiça pode determinar que o plano de saúde ou o poder público autorize uma cirurgia, disponibilize uma internação ou forneça um medicamento, conforme as necessidades de cada caso.
                    </p>
                    <p style="color: #CBD5E1; font-size: 0.98rem; line-height: 1.65; margin-bottom: 1.75rem;">
                        Para solicitar uma liminar, é fundamental apresentar um <strong>relatório médico detalhado</strong>, que demonstre a necessidade e a urgência do tratamento. A orientação jurídica desde o início ajuda a identificar quais informações e documentos são necessários para fundamentar o pedido.
                    </p>
                    <div>
                        <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura.%20Gostaria%20de%20orienta%C3%A7%C3%A3o%20sobre%20pedido%20de%20liminar." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>Meu caso é urgente</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 8: AVALIAÇÕES E DEPOIMENTOS DE CLIENTES
     ============================================================================== -->
<section class="section section-alt" id="depoimentos">
    <div class="container">
        <div class="section-header reveal">
            <span class="badge badge-slate section-tag">Avaliações no Google</span>
            <h2>Reconhecimento &amp; Confiança</h2>
            <p>
                O que nossos clientes dizem
            </p>
        </div>

        <div class="testimonials-grid mobile-carousel" id="carouselTestimonials">
            
            <!-- Avaliação 1: Victor Tulyn -->
            <div class="testimonial-card reveal">
                <div class="testimonial-header">
                    <div class="testimonial-stars" aria-label="Avaliação 5 de 5 estrelas">★★★★★</div>
                    <span class="google-badge-pill" title="Avaliação verificada no Google">
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Google</span>
                    </span>
                </div>
                <p class="testimonial-quote">
                    &ldquo;Fui muito bem atendido pela Dra. Laura! Desde o primeiro contato, foi muito atenciosa, educada e prestativa. Teve paciência para ouvir e esclarecer todas as minhas dúvidas, sempre passando muita confiança. Fiquei muito satisfeito com o atendimento e só tenho a agradecer. Recomendo muito!&rdquo;
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">VT</div>
                    <div class="author-details">
                        <strong>Victor Tulyn</strong>
                        <span>Avaliação 5 estrelas • Google Reviews</span>
                    </div>
                </div>
            </div>

            <!-- Avaliação 2: Rayane Dias -->
            <div class="testimonial-card reveal">
                <div class="testimonial-header">
                    <div class="testimonial-stars" aria-label="Avaliação 5 de 5 estrelas">★★★★★</div>
                    <span class="google-badge-pill" title="Avaliação verificada no Google">
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Google</span>
                    </span>
                </div>
                <p class="testimonial-quote">
                    &ldquo;Minha experiência com a Dra. Laura tem sido muito positiva. É uma profissional atenciosa, dedicada e comprometida com os direitos de seus clientes. Tem demonstrado profissionalismo, responsabilidade e cuidado, sempre buscando defender meus interesses da melhor maneira possível. É muito importante poder contar com uma advogada que transmite confiança e segurança em um momento tão delicado. Sou grata por toda a assistência e dedicação até aqui. Recomendo seu trabalho!&rdquo;
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">RD</div>
                    <div class="author-details">
                        <strong>Rayane Dias</strong>
                        <span>Avaliação 5 estrelas • Google Reviews</span>
                    </div>
                </div>
            </div>

            <!-- Avaliação 3: Ana Beatriz Tavares -->
            <div class="testimonial-card reveal">
                <div class="testimonial-header">
                    <div class="testimonial-stars" aria-label="Avaliação 5 de 5 estrelas">★★★★★</div>
                    <span class="google-badge-pill" title="Avaliação verificada no Google">
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Google</span>
                    </span>
                </div>
                <p class="testimonial-quote">
                    &ldquo;Minha experiência foi excelente! Fiquei muito satisfeita com o atendimento, desde o primeiro contato até o esclarecimento das minhas dúvidas. Fui muito bem recebida, com atenção, paciência e profissionalismo. Tudo foi explicado de forma clara, transmitindo segurança e confiança. É muito bom encontrar profissionais que realmente demonstram conhecimento, dedicação e cuidado com quem está sendo atendido. Saí muito satisfeita e com a certeza de que fiz uma ótima escolha. Recomendo de olhos fechados!&rdquo;
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">AB</div>
                    <div class="author-details">
                        <strong>Ana Beatriz Tavares</strong>
                        <span>Avaliação 5 estrelas • Google Reviews</span>
                    </div>
                </div>
            </div>

            <!-- Avaliação 4: Magno Santos -->
            <div class="testimonial-card reveal">
                <div class="testimonial-header">
                    <div class="testimonial-stars" aria-label="Avaliação 5 de 5 estrelas">★★★★★</div>
                    <span class="google-badge-pill" title="Avaliação verificada no Google">
                        <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                        </svg>
                        <span>Google</span>
                    </span>
                </div>
                <p class="testimonial-quote">
                    &ldquo;A doutora Laura é uma profissional de altíssimo gabarito, no nosso caso, ela nos mantém atualizados de todas as etapas do processo, explicando de forma simples as partes complexas. Indico para todos.&rdquo;
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">MS</div>
                    <div class="author-details">
                        <strong>Magno Santos</strong>
                        <span>Avaliação 5 estrelas • Google Reviews</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Indicadores / Dots do carrossel mobile -->
        <div class="carousel-dots" data-target="carouselTestimonials" aria-label="Navegação dos relatos de clientes">
            <button type="button" class="carousel-dot active" data-index="0" aria-label="Avaliação 1"></button>
            <button type="button" class="carousel-dot" data-index="1" aria-label="Avaliação 2"></button>
            <button type="button" class="carousel-dot" data-index="2" aria-label="Avaliação 3"></button>
            <button type="button" class="carousel-dot" data-index="3" aria-label="Avaliação 4"></button>
        </div>

        <!-- Botão CTA para o perfil e todas as avaliações no Google -->
        <div class="testimonials-footer reveal">
            <a href="https://share.google/nFWId8cEkphrF54Nc" target="_blank" rel="noopener noreferrer" class="btn-google-verified" aria-label="Ver perfil completo e todas as avaliações no Google">
                <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                </svg>
                <div class="btn-google-text">
                    <strong>Ver perfil e todas as avaliações no Google</strong>
                    <span>Classificação 5.0 estrelas ★★★★★ • Perfil Oficial Verificado</span>
                </div>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 9: PERGUNTAS FREQUENTES (FAQ COM ACCORDION)
     ============================================================================== -->
<section class="section section-deco-blue" id="faq">
    <!-- Linha Decorativa SVG na Borda Esquerda (5px desktop / 2.5px mobile) -->
    <svg class="section-left-line" viewBox="0 0 5 100" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="lineGrad-faq" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#B5A188" stop-opacity="0.15"/>
                <stop offset="6%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="94%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="100%" stop-color="#B5A188" stop-opacity="0.15"/>
            </linearGradient>
        </defs>
        <rect x="0" y="0" width="100%" height="100%" fill="url(#lineGrad-faq)" />
    </svg>
    <div class="container">
        <div class="section-header reveal">
            <span class="badge badge-terracotta section-tag">Esclarecimento de Dúvidas</span>
            <h2>Perguntas Frequentes Sobre Direito à Saúde</h2>
            <p>
                Esclarecimentos sobre os principais direitos de pacientes e familiares.
            </p>
        </div>

        <div class="faq-container reveal">
            
            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <div class="faq-question-content">
                        <span class="faq-category-tag">Negativa de Plano de Saúde</span>
                        <span class="faq-question-title">O plano de saúde negou minha cirurgia ou exame. O que fazer imediatamente?</span>
                    </div>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    <p>
                        A primeira providência é solicitar ao plano de saúde a <strong>negativa formal por escrito, com a justificativa da recusa</strong>, pois esse é um direito do paciente.
                    </p>
                    <p>
                        É importante saber que nem toda negativa de cobertura é legítima. Dependendo das circunstâncias, ela poderá ser contestada administrativa ou judicialmente, inclusive com pedido de liminar em situações de urgência.
                    </p>
                    <p>
                        A orientação de um advogado com atuação em Direito da Saúde é importante para avaliar a legalidade da negativa e identificar as medidas cabíveis.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <div class="faq-question-content">
                        <span class="faq-category-tag">Tutela de Urgência</span>
                        <span class="faq-question-title">Quanto tempo demora para sair uma decisão liminar na área da saúde?</span>
                    </div>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    <p>
                        Em situações de urgência, os pedidos de liminar recebem tratamento prioritário pelo Judiciário, podendo ser apreciados logo no início do processo. Em casos de risco iminente à saúde ou à vida, também é possível recorrer ao Plantão Judiciário, inclusive durante noites, fins de semana e feriados.
                    </p>
                    <p>
                        Por isso, a agilidade na preparação da ação é fundamental. Após a análise jurídica e o recebimento da documentação necessária, o pedido pode ser apresentado imediatamente, conforme a urgência e as particularidades do caso.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <div class="faq-question-content">
                        <span class="faq-category-tag">Rol da ANS</span>
                        <span class="faq-question-title">O plano pode se recusar a cobrir medicamento por estar fora do Rol da ANS?</span>
                    </div>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    <p>
                        Não de forma absoluta. A Lei nº 14.454/2022 prevê a possibilidade de cobertura de tratamentos e medicamentos não incluídos no Rol da ANS, desde que atendidos determinados requisitos legais.
                    </p>
                    <p>
                        O médico assistente é o profissional responsável pela indicação do tratamento mais adequado ao paciente. Por isso, a operadora não pode afastar essa indicação de maneira arbitrária, sendo necessária uma análise individualizada para verificar a legalidade da negativa.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <div class="faq-question-content">
                        <span class="faq-category-tag">Terapias & Autismo (TEA)</span>
                        <span class="faq-question-title">O plano pode limitar as sessões de terapia para crianças com Autismo (TEA)?</span>
                    </div>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    <p>
                        Não. A Resolução Normativa nº 541 da ANS afastou os limites de sessões com psicólogos, fonoaudiólogos, terapeutas ocupacionais e fisioterapeutas para pacientes com TEA ou outros transtornos globais do desenvolvimento. Assim, a imposição de um limite numérico de sessões para essas terapias é abusiva e pode ser contestada.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <div class="faq-question-content">
                        <span class="faq-category-tag">Fornecimento pelo SUS</span>
                        <span class="faq-question-title">Como conseguir medicamentos de alto custo pelo SUS?</span>
                    </div>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    <p>
                        O fornecimento de medicamentos de alto custo pelo SUS pode ser solicitado administrativamente e, em determinadas situações, pela via judicial.
                    </p>
                    <p>
                        Mesmo quando o medicamento não integra a lista de fornecimento do SUS, a Justiça admite sua concessão em situações excepcionais, conforme os critérios estabelecidos pelo STF e pelo STJ.
                    </p>
                    <p>
                        A análise da prescrição médica, da situação do paciente e dos requisitos legais é fundamental para identificar as medidas cabíveis.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <button type="button" class="faq-question" aria-expanded="false">
                    <div class="faq-question-content">
                        <span class="faq-category-tag">Atendimento Nacional e Internacional</span>
                        <span class="faq-question-title">Moro fora do Rio de Janeiro ou no exterior. Como funciona o atendimento on-line?</span>
                    </div>
                    <div class="faq-icon">+</div>
                </button>
                <div class="faq-answer">
                    <p>
                        A Dra. Laura Ferreira atende clientes em todo o Brasil e no exterior, em demandas relacionadas ao Direito da Saúde brasileiro, por meio do WhatsApp e de videoconferências.
                    </p>
                    <p>
                        Com os processos judiciais eletrônicos, a documentação pode ser enviada digitalmente, assim como a assinatura de procurações e contratos, permitindo a condução das demandas à distância, com praticidade e segurança.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 10: ARTIGOS & GUIA INFORMATIVO (SEO CONTENT HUB)
     ============================================================================== -->
<section class="section section-alt" id="artigos">
    <div class="container">
        <div class="section-header reveal">
            <span class="badge badge-slate section-tag">Conteúdo Informativo</span>
            <h2>Artigos & Orientações Jurídicas</h2>
            <p>
                Conhecimento e informação clara para ajudar você a entender seus direitos fundamentais na saúde:
            </p>
        </div>

        <div class="articles-grid mobile-carousel" id="carouselArticles">
            
            <!-- Artigo 1: Reembolso -->
            <article class="article-card reveal">
                <a href="/artigos/pagou-pelo-tratamento-reembolso.php" class="article-card-thumb-link" aria-label="Ler: Pagou pelo tratamento? Veja quando há direito ao reembolso!">
                    <div class="article-card-thumb">
                        <img src="/assets/artigos/pagou-pelo-tratamento-reembolso.webp" alt="Pagou pelo tratamento? Veja quando há direito ao reembolso!" loading="lazy" width="600" height="340">
                    </div>
                </a>
                <div class="article-card-body">
                    <div class="article-meta">
                        <span>⏱ 5 min de leitura</span>
                    </div>
                    <h3 class="article-card-title">Pagou pelo tratamento? Veja quando há direito ao reembolso!</h3>
                    <p class="article-card-desc">
                        Em determinadas situações, o plano de saúde pode ser obrigado a ressarcir despesas médicas assumidas pelo próprio paciente.
                    </p>
                    <a href="/artigos/pagou-pelo-tratamento-reembolso.php" class="area-card-cta">
                        <span>Ler Artigo Completo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>

            <!-- Artigo 2: Autismo -->
            <article class="article-card reveal">
                <a href="/artigos/autismo-e-planos-de-saude.php" class="article-card-thumb-link" aria-label="Ler: Autismo e Planos de Saúde: O Que Você Precisa Saber">
                    <div class="article-card-thumb">
                        <img src="/assets/artigos/autismo-e-planos-de-saude.webp" alt="Autismo e Planos de Saúde: O Que Você Precisa Saber" loading="lazy" width="600" height="340">
                    </div>
                </a>
                <div class="article-card-body">
                    <div class="article-meta">
                        <span>⏱ 4 min de leitura</span>
                    </div>
                    <h3 class="article-card-title">Autismo e Planos de Saúde: O Que Você Precisa Saber</h3>
                    <p class="article-card-desc">
                        Entenda os principais direitos das pessoas com TEA e como agir diante de negativas, limitações e práticas abusivas dos planos.
                    </p>
                    <a href="/artigos/autismo-e-planos-de-saude.php" class="area-card-cta">
                        <span>Ler Artigo Completo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>

            <!-- Artigo 3: Reajustes -->
            <article class="article-card reveal">
                <a href="/artigos/reajuste-plano-de-saude-quando-questionar.php" class="article-card-thumb-link" aria-label="Ler: Reajuste de plano de saúde: quando questionar?">
                    <div class="article-card-thumb">
                        <img src="/assets/artigos/reajuste-plano-de-saude-quando-questionar.webp" alt="Reajuste de plano de saúde: quando questionar?" loading="lazy" width="600" height="340">
                    </div>
                </a>
                <div class="article-card-body">
                    <div class="article-meta">
                        <span>⏱ 5 min de leitura</span>
                    </div>
                    <h3 class="article-card-title">Reajuste de plano de saúde: quando questionar?</h3>
                    <p class="article-card-desc">
                        Saiba quais fatores influenciam os reajustes, as regras impostas pela ANS e pelo Estatuto do Idoso e quando o aumento merece atenção.
                    </p>
                    <a href="/artigos/reajuste-plano-de-saude-quando-questionar.php" class="area-card-cta">
                        <span>Ler Artigo Completo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>

            <!-- Artigo 4: Coparticipação -->
            <article class="article-card reveal">
                <a href="/artigos/custos-plano-coparticipacao.php" class="article-card-thumb-link" aria-label="Ler: Quando os custos do plano começam a comprometer o tratamento">
                    <div class="article-card-thumb">
                        <img src="/assets/artigos/custos-plano-coparticipacao.webp" alt="Quando os custos do plano começam a comprometer o tratamento" loading="lazy" width="600" height="340">
                    </div>
                </a>
                <div class="article-card-body">
                    <div class="article-meta">
                        <span>⏱ 4 min de leitura</span>
                    </div>
                    <h3 class="article-card-title">Quando os custos do plano começam a comprometer o tratamento</h3>
                    <p class="article-card-desc">
                        Entenda como funcionam as coparticipações e por que cobranças excessivas têm sido cada vez mais questionadas judicialmente.
                    </p>
                    <a href="/artigos/custos-plano-coparticipacao.php" class="area-card-cta">
                        <span>Ler Artigo Completo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>

            <!-- Artigo 5: Medicamentos de Alto Custo -->
            <article class="article-card reveal">
                <a href="/artigos/medicamento-alto-custo-o-que-fazer.php" class="article-card-thumb-link" aria-label="Ler: Plano de saúde negou medicamento de alto custo. O que fazer?">
                    <div class="article-card-thumb">
                        <img src="/assets/artigos/medicamento-alto-custo-o-que-fazer.webp" alt="Plano de saúde negou medicamento de alto custo. O que fazer?" loading="lazy" width="600" height="340">
                    </div>
                </a>
                <div class="article-card-body">
                    <div class="article-meta">
                        <span>⏱ 4 min de leitura</span>
                    </div>
                    <h3 class="article-card-title">Plano de saúde negou medicamento de alto custo. O que fazer?</h3>
                    <p class="article-card-desc">
                        Saiba o que fazer quando a negativa coloca o sucesso do tratamento em risco e conheça a jurisprudência para liberação imediata.
                    </p>
                    <a href="/artigos/medicamento-alto-custo-o-que-fazer.php" class="area-card-cta">
                        <span>Ler Artigo Completo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>

            <!-- Artigo 6: Cirurgia Urgente sem Especialista -->
            <article class="article-card reveal">
                <a href="/artigos/cirurgia-urgente-sem-especialista.php" class="article-card-thumb-link" aria-label="Ler: Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?">
                    <div class="article-card-thumb">
                        <img src="/assets/artigos/cirurgia-urgente-sem-especialista.webp" alt="Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?" loading="lazy" width="600" height="340">
                    </div>
                </a>
                <div class="article-card-body">
                    <div class="article-meta">
                        <span>⏱ 4 min de leitura</span>
                    </div>
                    <h3 class="article-card-title">Precisa fazer uma cirurgia urgente, mas seu plano não tem especialista?</h3>
                    <p class="article-card-desc">
                        Entenda quais são os seus direitos como paciente e saiba como a Justiça determina o custeio em hospitais e médicos particulares.
                    </p>
                    <a href="/artigos/cirurgia-urgente-sem-especialista.php" class="area-card-cta">
                        <span>Ler Artigo Completo</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>

        </div>

        <!-- Indicadores / Dots do carrossel mobile -->
        <div class="carousel-dots" data-target="carouselArticles" aria-label="Navegação dos artigos jurídicos">
            <button type="button" class="carousel-dot active" data-index="0" aria-label="Artigo 1"></button>
            <button type="button" class="carousel-dot" data-index="1" aria-label="Artigo 2"></button>
            <button type="button" class="carousel-dot" data-index="2" aria-label="Artigo 3"></button>
            <button type="button" class="carousel-dot" data-index="3" aria-label="Artigo 4"></button>
            <button type="button" class="carousel-dot" data-index="4" aria-label="Artigo 5"></button>
            <button type="button" class="carousel-dot" data-index="5" aria-label="Artigo 6"></button>
        </div>

        <!-- Botão para a Página Geral de Artigos -->
        <div style="text-align: center; margin-top: 2.75rem;">
            <a href="/artigos/" class="btn btn-outline" style="padding: 0.95rem 2rem; font-size: 1rem; border-color: var(--color-terracotta); color: var(--color-terracotta);">
                <span>Acessar Todos os Artigos &amp; Orientações</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- ==============================================================================
     SEÇÃO 11: CONTATO DIRETO & FORMULÁRIO
     ============================================================================== -->
<section class="section section-deco-blue" id="contato">
    <!-- Linha Decorativa SVG na Borda Esquerda (5px desktop / 2.5px mobile) -->
    <svg class="section-left-line" viewBox="0 0 5 100" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="lineGrad-contato" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#B5A188" stop-opacity="0.15"/>
                <stop offset="6%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="94%" stop-color="#B5A188" stop-opacity="1"/>
                <stop offset="100%" stop-color="#B5A188" stop-opacity="0.15"/>
            </linearGradient>
        </defs>
        <rect x="0" y="0" width="100%" height="100%" fill="url(#lineGrad-contato)" />
    </svg>
    <div class="container">
        <div class="contact-grid">
            
            <!-- Card de Informações Oficiais -->
            <div class="contact-info-card reveal">
                <span class="badge badge-ivory section-tag" style="align-self: flex-start; margin-bottom: 1rem;">Canais Oficiais</span>
                <h2 style="color: var(--color-white); font-size: 2.2rem; margin-bottom: 1rem;">
                    Fale Diretamente Conosco
                </h2>
                <p style="color: var(--color-ivory); font-size: 0.95rem; line-height: 1.65;">
                    Seja para uma ação emergencial com pedido de liminar ou para tirar dúvidas preventivas, estamos à disposição para analisar sua situação com a celeridade e o cuidado que ela exige.
                </p>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                        </div>
                        <div>
                            <span class="contact-info-label">WhatsApp de Atendimento & Urgências</span>
                            <div class="contact-info-val">
                                <a href="https://wa.me/5521993292332" target="_blank" style="color: #25D366; text-decoration: none;">(21) 99329-2332</a>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <span class="contact-info-label">E-mail Profissional</span>
                            <div class="contact-info-val">
                                <a href="mailto:lauraferreraadv@gmail.com" style="color: var(--color-white); text-decoration: none;">lauraferreraadv@gmail.com</a>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <div>
                            <span class="contact-info-label">Instagram Oficial</span>
                            <div class="contact-info-val">
                                <a href="https://www.instagram.com/lauraferreiraadv/" target="_blank" style="color: #B5A188; text-decoration: none;">@lauraferreiraadv</a>
                            </div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <span class="contact-info-label">Localização & Abrangência</span>
                            <div class="contact-info-val" style="font-size: 0.9rem;">
                                Rio de Janeiro - RJ • Atendimento on-line em todo o Brasil e no exterior
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid rgba(234, 224, 213, 0.15);">
                    <a href="https://wa.me/5521993292332?text=Ol%C3%A1%2C%20Dra.%20Laura%20Ferreira.%20Gostaria%20de%20um%20atendimento%20jur%C3%ADdico." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp" style="width: 100%;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                        <span>Abrir Conversa Direta no WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Formulário de Contato -->
            <div class="contact-form-card reveal">
                <span class="badge badge-terracotta section-tag" style="align-self: flex-start; margin-bottom: 0.85rem;">Canal Direto de Análise</span>
                <h3 style="font-size: 1.5rem; color: var(--color-slate-dark); margin-bottom: 0.5rem;">
                    Envie os Detalhes do Seu Caso
                </h3>
                <p style="color: #6B7280; font-size: 0.9rem; margin-bottom: 1.75rem;">
                    Preencha os campos abaixo com total sigilo profissional. Retornaremos o mais breve possível.
                </p>

                <form id="contactForm">
                    <input type="hidden" name="triage_case" id="triageHiddenCase" value="">
                    <input type="text" name="website" value="" style="display:none !important" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <div class="form-group">
                        <label for="formName" class="form-label">Seu Nome Completo *</label>
                        <input type="text" id="formName" name="name" class="form-control" placeholder="Ex: Maria Silva" required>
                    </div>

                    <div class="form-row-phone-email">
                        <div class="form-group">
                            <label for="formPhone" class="form-label">WhatsApp com DDD *</label>
                            <input type="tel" id="formPhone" name="phone" class="form-control" placeholder="Ex: (21) 99999-9999" required>
                        </div>
                        <div class="form-group">
                            <label for="formEmail" class="form-label">Seu Melhor E-mail *</label>
                            <input type="email" id="formEmail" name="email" class="form-control" placeholder="Ex: seuemail@exemplo.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="formSubject" class="form-label">Assunto Principal *</label>
                        <select id="formSubject" name="subject" class="form-control" required>
                            <option value="">Selecione o assunto...</option>
                            <option value="Negativa de Cirurgia ou Exame">Negativa de Cirurgia ou Exame</option>
                            <option value="Medicamento de Alto Custo">Medicamento de Alto Custo (Planos ou SUS)</option>
                            <option value="Autismo e Terapias (TEA)">Terapias para Autismo (TEA)</option>
                            <option value="Erro Médico ou Hospitalar">Erro Médico ou Hospitalar</option>
                            <option value="Reajuste Abusivo de Plano">Reajuste Abusivo de Plano de Saúde</option>
                            <option value="Outro Assunto em Saúde">Outro Assunto em Saúde</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="formMessage" class="form-label">Breve Resumo do Ocorrido *</label>
                        <textarea id="formMessage" name="message" class="form-control" placeholder="Descreva brevemente o que aconteceu, nome do plano ou se é SUS, se possui laudo médico em mãos e se há prazo limite..." required></textarea>
                    </div>

                    <div style="margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                            <span>Enviar Mensagem para Análise</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>
                    </div>

                    <div class="form-privacy-note">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <span>Atendimento sigiloso sob estrito cumprimento da LGPD e do Código de Ética da OAB.</span>
                    </div>

                    <div id="formStatusMsg" class="form-status-msg"></div>
                </form>
            </div>

        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
