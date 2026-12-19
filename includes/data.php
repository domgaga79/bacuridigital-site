<?php
declare(strict_types=1);

function bd_h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function bd_whatsapp_link(string $mensagem): string
{
    return 'https://wa.me/5571993143374?text=' . rawurlencode($mensagem);
}

$bdSite = [
    'name' => 'Bacuri Digital',
    'title' => 'Bacuri Digital | Sistemas, sites e soluções digitais',
    'description' => 'A Bacuri Digital desenvolve sistemas web, sites, landing pages, cardápios digitais e plataformas de gestão para empresas que querem vender melhor e organizar processos.',
    'url' => 'https://bacuridigital.com',
    'phone' => '(71) 99314-3374',
    'whatsapp' => '5571993143374',
    'email' => 'digitalbacuri@gmail.com',
    'og_image' => 'https://bacuridigital.com/assets/img/bacuri-og.png',
];

$bdSystems = [
    [
        'name' => 'Comandaria Express',
        'slug' => 'comandaria-express',
        'icon' => '🍽️',
        'tag' => 'Em operação',
        'tag_class' => 'is-live',
        'market' => 'Bares, restaurantes e lanchonetes',
        'headline' => 'Comandas, mesas, cozinha, caixa e relatórios em uma operação integrada.',
        'description' => 'Sistema de atendimento e PDV para controlar pedidos por mesa ou cliente, acompanhar produção na cozinha, fechar contas no caixa, imprimir pedidos e visualizar indicadores da operação.',
        'features' => ['Mesas e comandas', 'Painel de cozinha', 'Painel de caixa', 'Fechamento de caixa', 'Relatórios', 'Impressão de pedidos'],
        'url' => 'https://comandaria.bacuridigital.com/landing-page.php',
        'button' => 'Ver Comandaria',
    ],
    [
        'name' => 'Mesaria Express',
        'slug' => 'mesaria-express',
        'icon' => '📲',
        'tag' => 'QR Code',
        'tag_class' => 'is-new',
        'market' => 'Autoatendimento por mesa',
        'headline' => 'O próprio cliente faz o pedido pelo QR Code da mesa.',
        'description' => 'Camada pública para cardápio digital, carrinho e envio de pedido pelo cliente, integrada aos módulos de produtos, cozinha, caixa e acompanhamento de conta.',
        'features' => ['Pedido por QR Code', 'Cardápio público', 'Carrinho mobile', 'Integração com cozinha', 'Conta pública', 'Fluxo sem login'],
        'url' => 'https://comandaria.bacuridigital.com/landing-page.php#mesaria',
        'button' => 'Conhecer Mesaria',
    ],
    [
        'name' => 'Orçamentaria Express',
        'slug' => 'orcamentaria-express',
        'icon' => '🧾',
        'tag' => 'Multitenant',
        'tag_class' => 'is-live',
        'market' => 'Oficinas, mecânicas e serviços',
        'headline' => 'Orçamentos profissionais em segundos, com PDF e aprovação eletrônica.',
        'description' => 'Plataforma para cadastro de clientes, montagem rápida de orçamentos, geração de PDFs, envio por link público, aprovação online, acompanhamento de status e estatísticas comerciais.',
        'features' => ['PDF profissional', 'Aprovação online', 'Link público', 'Produtos inteligentes', 'Taxa de conversão', 'Planos FREE e PRO'],
        'url' => 'https://www.mecanica.bacuridigital.com/landing-page.php',
        'button' => 'Ver Orçamentaria',
    ],
    [
        'name' => 'Condominaria Express',
        'slug' => 'condominaria-express',
        'icon' => '🏢',
        'tag' => 'Em desenvolvimento',
        'tag_class' => 'is-build',
        'market' => 'Condomínios e administradoras',
        'headline' => 'Tudo que o condomínio precisa em um só sistema.',
        'description' => 'Solução para síndicos, administradoras, portaria e moradores, com comunicação, documentos, ocorrências, reservas, financeiro, assembleias, votações e níveis de acesso.',
        'features' => ['Moradores e unidades', 'Ocorrências', 'Avisos', 'Reservas', 'Financeiro', 'Votações e assembleias'],
        'url' => 'https://condominaria.bacuridigital.com/',
        'button' => 'Ver Condominaria',
    ],
    [
        'name' => 'Salonaria Express',
        'slug' => 'salonaria-express',
        'icon' => '✂️',
        'tag' => 'Novo nicho',
        'tag_class' => 'is-new',
        'market' => 'Salões, barbearias e estética',
        'headline' => 'Agenda, clientes, serviços, equipe, produtos, comissões e caixa.',
        'description' => 'Sistema para organizar atendimentos, profissionais, vendas de produtos, serviços, abertura e fechamento de caixa, relatórios e rotina comercial de salões e barbearias.',
        'features' => ['Agenda', 'Profissionais', 'Serviços', 'Produtos', 'Comissões', 'Caixa'],
        'url' => '#contato',
        'button' => 'Solicitar demonstração',
    ],
    [
        'name' => 'Lava Jato Express',
        'slug' => 'lava-jato-express',
        'icon' => '🚘',
        'tag' => 'Novo nicho',
        'tag_class' => 'is-new',
        'market' => 'Lava jato e estética automotiva',
        'headline' => 'Controle de serviços, clientes, veículos, caixa e histórico.',
        'description' => 'Base para lava jato com cadastro de serviços, veículos, clientes, status de atendimento, recebimentos e organização diária da operação.',
        'features' => ['Serviços', 'Clientes', 'Veículos', 'Atendimentos', 'Caixa', 'Histórico'],
        'url' => '#contato',
        'button' => 'Falar sobre o sistema',
    ],
    [
        'name' => 'Academia Express',
        'slug' => 'academia-express',
        'icon' => '🏋️',
        'tag' => 'Novo nicho',
        'tag_class' => 'is-new',
        'market' => 'Academias e studios',
        'headline' => 'Alunos, planos, mensalidades, treinos e controle administrativo.',
        'description' => 'Sistema para gestão de academia com cadastro de alunos, planos, controle financeiro, vencimentos, acompanhamento de treinos e painel de gestão.',
        'features' => ['Alunos', 'Planos', 'Mensalidades', 'Treinos', 'Vencimentos', 'Relatórios'],
        'url' => '#contato',
        'button' => 'Conhecer proposta',
    ],
    [
        'name' => 'Distribuidora Express',
        'slug' => 'distribuidora-express',
        'icon' => '🍻',
        'tag' => 'Novo nicho',
        'tag_class' => 'is-new',
        'market' => 'Distribuidoras de bebidas',
        'headline' => 'Produtos, estoque, vendas, clientes e controle operacional.',
        'description' => 'Sistema para distribuidoras com cadastro de produtos, controle de estoque, vendas, movimentações, clientes, caixa e visão gerencial.',
        'features' => ['Produtos', 'Estoque', 'Vendas', 'Clientes', 'Caixa', 'Indicadores'],
        'url' => '#contato',
        'button' => 'Solicitar análise',
    ],
    [
        'name' => 'Solar Express',
        'slug' => 'solar-express',
        'icon' => '☀️',
        'tag' => 'PD&I',
        'tag_class' => 'is-build',
        'market' => 'Energia solar e sustentabilidade',
        'headline' => 'Simulação, proposta, aprovação digital e acompanhamento de projetos solares.',
        'description' => 'Conceito de plataforma SaaS para empresas de energia solar, com cadastro de clientes, simulação de economia, propostas em PDF, aprovação digital, status de projeto e indicadores.',
        'features' => ['Simulação', 'PDF de proposta', 'Aprovação digital', 'Status do projeto', 'WhatsApp', 'Indicadores'],
        'url' => '#contato',
        'button' => 'Conversar sobre Solar',
    ],
    [
        'name' => 'Cardápio Digital Bacuri',
        'slug' => 'cardapio-digital-bacuri',
        'icon' => '📋',
        'tag' => 'Serviço ativo',
        'tag_class' => 'is-live',
        'market' => 'Alimentação e delivery',
        'headline' => 'Cardápio online com endereço personalizado e apoio à inclusão no iFood.',
        'description' => 'Organização digital de produtos, categorias e preços, com possibilidade de subdomínio personalizado e suporte para estruturação inicial no iFood.',
        'features' => ['Cardápio online', 'Categorias', 'Preços', 'Subdomínio', 'Atualizações', 'Apoio iFood'],
        'url' => '#contato',
        'button' => 'Criar cardápio',
    ],
];

$bdServices = [
    [
        'icon' => '🧩',
        'title' => 'Sistemas web sob medida',
        'text' => 'Desenvolvimento de plataformas para gestão, atendimento, vendas, relatórios, permissões e operação diária.',
    ],
    [
        'icon' => '🚀',
        'title' => 'Landing pages comerciais',
        'text' => 'Páginas modernas, responsivas e persuasivas para divulgar serviços, produtos, campanhas e negócios locais.',
    ],
    [
        'icon' => '📱',
        'title' => 'Cardápio digital e QR Code',
        'text' => 'Cardápios online, subdomínios personalizados, fluxo de pedido e organização para restaurantes e delivery.',
    ],
    [
        'icon' => '📊',
        'title' => 'Dashboards e relatórios',
        'text' => 'Indicadores para acompanhar vendas, orçamentos, atendimentos, status, conversão e operação.',
    ],
    [
        'icon' => '🤖',
        'title' => 'Automação e IA aplicada',
        'text' => 'Aplicação prática de automações, geração de textos, propostas, padronização de processos e apoio à decisão.',
    ],
    [
        'icon' => '🎨',
        'title' => 'Identidade digital e presença online',
        'text' => 'Sites institucionais, ajustes visuais, OG para WhatsApp, ícones, marca e estrutura de comunicação digital.',
    ],
];

$bdStats = [
    ['value' => '10+', 'label' => 'Soluções e nichos em evolução'],
    ['value' => 'Mobile-first', 'label' => 'Interfaces pensadas para celular'],
    ['value' => 'PHP + JS', 'label' => 'Stack objetiva e hospedável'],
    ['value' => 'SaaS', 'label' => 'Produtos com visão multitenant'],
];

$bdPortfolioLinks = [
    ['name' => 'Comandaria Express', 'url' => 'https://comandaria.bacuridigital.com/landing-page.php'],
    ['name' => 'Orçamentaria Express', 'url' => 'https://www.mecanica.bacuridigital.com/landing-page.php'],
    ['name' => 'Condominaria Express', 'url' => 'https://condominaria.bacuridigital.com/'],
    ['name' => 'Bacuri Digital', 'url' => 'https://bacuridigital.com'],
];
