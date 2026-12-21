<?php
$catalogo = $catalogo ?? false;
$titulo = $catalogo ? 'Catálogo de sistemas' : 'Sistemas, sites e automação';
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $titulo ?> | Bacuri Digital</title>
<meta name="description" content="Explore sistemas para restaurantes, comércio, serviços, imobiliárias e agronegócio. Veja as telas e peça uma demonstração à Bacuri Digital.">
<meta name="theme-color" content="#062e26">
<meta property="og:locale" content="pt_BR">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Bacuri Digital">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:title" content="<?= $titulo ?> | Bacuri Digital">
<meta property="og:image" content="https://bacuridigital.com/assets/img/bacuri-og.png">
<link rel="icon" href="assets/img/bacuri-icon.png">
<link rel="stylesheet" href="assets/catalogo/vitrine.css">
<script defer src="assets/catalogo/vitrine.js"></script>
</head>
<body>
<header id="inicio"><div class="wrap row">
<a class="brand" href="index.php"><img src="assets/img/bacuri-logo.png" alt="" onerror="this.hidden=true">Bacuri <span>Digital</span></a>
<nav><a href="index.php">Início</a><a href="projetos.php">Sistemas</a><a href="servicos.php">Serviços</a><a href="sobre.php">Sobre</a><a href="contato.php">Contato</a></nav>
<a class="btn" href="https://wa.me/5571993143374?text=Ol%C3%A1%21%20Quero%20conhecer%20os%20sistemas%20Bacuri.">WhatsApp →</a>
</div></header>
<main id="conteudo">
<?php if (!$catalogo): ?>
<section class="hero"><div class="wrap split">
<div><div class="eyebrow">Bacuri Digital &nbsp; / &nbsp; Software para empresas</div>
<h1>Seu negócio,<br><em>mais organizado.</em></h1>
<p>Do pedido na mesa à instalação de uma rede de proteção, encontre um sistema para acompanhar cada etapa do trabalho.</p>
<div class="actions"><a class="btn" href="#sistemas">Explorar sistemas ↓</a><a href="servicos.php">Projetos sob medida →</a></div></div>
<div class="show"><button id="zoom" aria-label="Ampliar tela em destaque"><img id="screen" src="assets/catalogo/2.webp" alt="Funil de vendas do Rede Express"></button>
<div class="row"><span id="caption" aria-live="polite">Rede Express · Funil de vendas</span><div><button id="prev" aria-label="Tela anterior">←</button> <button id="next" aria-label="Próxima tela">→</button></div></div></div>
</div></section>
<?php endif ?>
<section class="wrap" id="sistemas">
<div class="row heading"><div><div class="eyebrow">Catálogo de soluções</div>
<<?= $catalogo ? 'h1' : 'h2' ?>>Sistemas por segmento</<?= $catalogo ? 'h1' : 'h2' ?>></div>
<input type="search" placeholder="Buscar por nome ou atividade" aria-label="Buscar sistemas"></div>
<div id="filters" class="actions"></div><div role="status" id="count"></div>
<div class="grid">
<article data-cat="Serviços"><button class="photo" aria-label="Ampliar tela de Rede Express"><img loading="lazy" src="assets/catalogo/2.webp" alt="Tela demonstrativa de Rede Express"></button>
 <small>Serviços</small><h3>Rede Express</h3><p>Acompanhe a venda de redes de proteção desde a primeira medição até a instalação e a garantia.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Rede%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Alimentação"><button class="photo" aria-label="Ampliar tela de Comandaria Express"><img loading="lazy" src="assets/catalogo/4.png" alt="Tela demonstrativa de Comandaria Express"></button>
 <small>Alimentação</small><h3>Comandaria Express</h3><p>Registre pedidos por mesa, envie para a cozinha e feche a comanda no caixa.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Comandaria%20Express.">Pedir demonstração →</a><a href="https://comandaria.bacuridigital.com/landing-page.php">Ver site →</a></div></article>
<article data-cat="Imóveis"><button class="photo" aria-label="Ampliar tela de ASC Imobiliária"><img loading="lazy" src="assets/catalogo/15.jpg" alt="Tela demonstrativa de ASC Imobiliária"></button>
 <small>Imóveis</small><h3>ASC Imobiliária</h3><p>Acompanhe as etapas da regularização fundiária e organize os documentos de cada imóvel.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20ASC%20Imobili%C3%A1ria.">Pedir demonstração →</a></div></article>
<article data-cat="Comércio"><button class="photo" aria-label="Ampliar tela de PDV Offline"><img loading="lazy" src="assets/catalogo/5.png" alt="Tela demonstrativa de PDV Offline"></button>
 <small>Comércio</small><h3>PDV Offline</h3><p>Registre vendas no balcão e opere o caixa mesmo sem conexão com a internet.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20PDV%20Offline.">Pedir demonstração →</a></div></article>
<article data-cat="Imóveis"><button class="photo" aria-label="Ampliar tela de Condominária Express"><img loading="lazy" src="assets/catalogo/3.jpg" alt="Tela demonstrativa de Condominária Express"></button>
 <small>Imóveis</small><h3>Condominária Express</h3><p>Centralize comunicados, reservas de áreas comuns, ocorrências e contas do condomínio.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Condomin%C3%A1ria%20Express.">Pedir demonstração →</a><a href="https://condominaria.bacuridigital.com/">Ver site →</a></div></article>
<article data-cat="Serviços"><button class="photo" aria-label="Ampliar tela de Orçamentaria Express"><img loading="lazy" src="assets/catalogo/0.png" alt="Tela demonstrativa de Orçamentaria Express"></button>
 <small>Serviços</small><h3>Orçamentaria Express</h3><p>Monte orçamentos de oficina em PDF e envie um link para o cliente aprovar os serviços.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Or%C3%A7amentaria%20Express.">Pedir demonstração →</a><a href="https://www.mecanica.bacuridigital.com/landing-page.php">Ver site →</a></div></article>
<article data-cat="Imóveis"><button class="photo" aria-label="Ampliar tela de SAC Gestão Imobiliária"><img loading="lazy" src="assets/catalogo/16.jpg" alt="Tela demonstrativa de SAC Gestão Imobiliária"></button>
 <small>Imóveis</small><h3>SAC Gestão Imobiliária</h3><p>Organize o catálogo de imóveis e os processos de regularização de diferentes imobiliárias.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20SAC%20Gest%C3%A3o%20Imobili%C3%A1ria.">Pedir demonstração →</a></div></article>
<article data-cat="Serviços"><button class="photo" aria-label="Ampliar tela de Turismo Express"><img loading="lazy" src="assets/catalogo/13.jpg" alt="Tela demonstrativa de Turismo Express"></button>
 <small>Serviços</small><h3>Turismo Express</h3><p>Apresente roteiros e pacotes turísticos e acompanhe as reservas dos viajantes.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Turismo%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Serviços"><button class="photo" aria-label="Ampliar tela de Coletaria Express"><img loading="lazy" src="assets/catalogo/14.jpg" alt="Tela demonstrativa de Coletaria Express"></button>
 <small>Serviços</small><h3>Coletaria Express</h3><p>Planeje rotas de coleta seletiva e registre o peso e o destino de cada material reciclável.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Coletaria%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Saúde e beleza"><button class="photo" aria-label="Ampliar tela de Academia Express"><img loading="lazy" src="assets/catalogo/6.jpg" alt="Tela demonstrativa de Academia Express"></button>
 <small>Saúde e beleza</small><h3>Academia Express</h3><p>Confira a presença dos alunos, acompanhe treinos e veja quais mensalidades estão vencendo.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Academia%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Saúde e beleza"><button class="photo" aria-label="Ampliar tela de Salonaria Express"><img loading="lazy" src="assets/catalogo/7.jpg" alt="Tela demonstrativa de Salonaria Express"></button>
 <small>Saúde e beleza</small><h3>Salonaria Express</h3><p>Organize a agenda do salão ou da barbearia por profissional e feche o caixa do dia.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Salonaria%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Saúde e beleza"><button class="photo" aria-label="Ampliar tela de Veterinária Express"><img loading="lazy" src="assets/catalogo/11.jpg" alt="Tela demonstrativa de Veterinária Express"></button>
 <small>Saúde e beleza</small><h3>Veterinária Express</h3><p>Consulte o prontuário de cada pet, as vacinas aplicadas e os próximos atendimentos.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Veterin%C3%A1ria%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Comércio"><button class="photo" aria-label="Ampliar tela de Distribuidora Express"><img loading="lazy" src="assets/catalogo/10.jpg" alt="Tela demonstrativa de Distribuidora Express"></button>
 <small>Comércio</small><h3>Distribuidora Express</h3><p>Separe pedidos de bebidas, acompanhe entregas e confira o estoque da distribuidora.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Distribuidora%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Comércio"><button class="photo" aria-label="Ampliar tela de Celularia Express"><img loading="lazy" src="assets/catalogo/12.jpg" alt="Tela demonstrativa de Celularia Express"></button>
 <small>Comércio</small><h3>Celularia Express</h3><p>Abra ordens de serviço por aparelho e acompanhe os reparos e as vendas da assistência técnica.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Celularia%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Serviços"><button class="photo" aria-label="Ampliar tela de LavaJato Express"><img loading="lazy" src="assets/catalogo/8.jpg" alt="Tela demonstrativa de LavaJato Express"></button>
 <small>Serviços</small><h3>LavaJato Express</h3><p>Veja quais veículos aguardam lavagem, os serviços de cada carro e os valores a receber.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20LavaJato%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Serviços"><button class="photo" aria-label="Ampliar tela de Dry Cleaning Express"><img loading="lazy" src="assets/catalogo/9.jpg" alt="Tela demonstrativa de Dry Cleaning Express"></button>
 <small>Serviços</small><h3>Dry Cleaning Express</h3><p>Registre as peças da lavanderia, acompanhe a produção e emita a ordem de serviço em PDF.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Dry%20Cleaning%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Agro">
 <small>Agro</small><h3>AgroSonar</h3><p>Encontre ofertas agrícolas por cidade ou distância e compare as opções de entrega e retirada.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20AgroSonar.">Pedir demonstração →</a><a href="https://agrosonar.site/">Ver site →</a></div></article>
<article data-cat="Serviços">
 <small>Serviços</small><h3>Bacuri Agenda</h3><p>Organize os clientes e os serviços agendados para cada dia.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Bacuri%20Agenda.">Pedir demonstração →</a></div></article>
<article data-cat="Alimentação">
 <small>Alimentação</small><h3>Mesaria Express</h3><p>Deixe o cliente consultar o cardápio e fazer o pedido pelo QR Code da mesa.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Mesaria%20Express.">Pedir demonstração →</a><a href="https://comandaria.bacuridigital.com/landing-page.php">Ver site →</a></div></article>
<article data-cat="Alimentação">
 <small>Alimentação</small><h3>Rango • Cardápio Digital</h3><p>Apresente o cardápio online da sua lanchonete ou restaurante e gerencie os pedidos recebidos.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Rango%20%E2%80%A2%20Card%C3%A1pio%20Digital.">Pedir demonstração →</a></div></article>
<article data-cat="Comércio">
 <small>Comércio</small><h3>Oficina &amp; PDV Express</h3><p>Controle a venda de autopeças no balcão e os serviços da oficina no mesmo caixa.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Oficina%20%26%20PDV%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Comércio">
 <small>Comércio</small><h3>Depósito Express</h3><p>Confira entradas, saídas e compras de mercadorias no depósito ou na loja de rações.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Dep%C3%B3sito%20Express.">Pedir demonstração →</a></div></article>
<article data-cat="Serviços">
 <small>Serviços</small><h3>Solar Express</h3><p>Projeto sob medida para registrar oportunidades, propostas e documentos de instalações solares.</p>
 <div class="row"><a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20Bacuri%20Digital%21%20Quero%20uma%20demonstra%C3%A7%C3%A3o%20de%20Solar%20Express.">Pedir demonstração →</a></div></article>
</div>
</section>
<section class="other" id="servicos-resumo"><div class="wrap"><h2>Precisa de algo específico?</h2>
<p>Também criamos sites, páginas de vendas, integrações e automações para sua empresa.</p>
<a class="btn" href="contato.php">Conversar sobre meu projeto →</a></div></section>
</main>
<footer><div class="wrap row"><strong>Bacuri Digital · Amargosa, BA</strong><a href="https://github.com/domgaga79/bacuri-sistemas">Portfólio no GitHub →</a><a href="tel:+5571993143374">(71) 99314-3374</a></div></footer>
<dialog><form method="dialog"><button>Fechar ×</button></form><img alt=""></dialog>
</body></html>
