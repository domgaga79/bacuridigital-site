<?php
declare(strict_types=1);
require_once __DIR__ . '/data.php';

function bd_page_start(string $pageTitle, string $pageDescription, string $active = 'inicio'): void
{
    global $bdSite;
    $title = $pageTitle !== '' ? $pageTitle . ' | Bacuri Digital' : $bdSite['title'];
    $url = rtrim($bdSite['url'], '/') . '/' . basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= bd_h($title) ?></title>
    <meta name="description" content="<?= bd_h($pageDescription) ?>">
    <meta name="theme-color" content="#061a12">

    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="Bacuri Digital">
    <meta property="og:title" content="<?= bd_h($title) ?>">
    <meta property="og:description" content="<?= bd_h($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= bd_h($url) ?>">
    <meta property="og:image" content="<?= bd_h($bdSite['og_image']) ?>">
    <meta property="og:image:secure_url" content="<?= bd_h($bdSite['og_image']) ?>">
    <meta property="og:image:type" content="image/png">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= bd_h($title) ?>">
    <meta name="twitter:description" content="<?= bd_h($pageDescription) ?>">
    <meta name="twitter:image" content="<?= bd_h($bdSite['og_image']) ?>">

    <link rel="icon" href="assets/img/bacuri-icon.png" type="image/png">
    <link rel="stylesheet" href="assets/css/site.css?v=20260525">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand brand-glow" href="index.php#inicio" aria-label="Bacuri Digital">
            <span class="brand-img-wrap">
                <img src="assets/img/bacuri-logo.png" alt="Bacuri Digital" onerror="this.style.display='none';this.closest('.brand').classList.add('brand-text-only');">
            </span>
            <span class="brand-fallback">
                <strong>Bacuri Digital</strong>
                <small>Sistemas, sites e soluções digitais</small>
            </span>
        </a>

        <nav class="desktop-nav" aria-label="Navegação principal">
            <a class="<?= $active === 'inicio' ? 'active' : '' ?>" href="index.php">Início</a>
            <a class="<?= $active === 'servicos' ? 'active' : '' ?>" href="servicos.php">Serviços</a>
            <a class="<?= $active === 'projetos' ? 'active' : '' ?>" href="projetos.php">Sistemas</a>
            <a class="<?= $active === 'sobre' ? 'active' : '' ?>" href="sobre.php">Sobre</a>
            <a class="<?= $active === 'contato' ? 'active' : '' ?>" href="contato.php">Contato</a>
        </nav>

        <div class="header-actions">
            <a class="btn btn-primary btn-sm btn-shine" href="<?= bd_h(bd_whatsapp_link('Olá, Bacuri Digital! Quero conhecer os sistemas atualizados.')) ?>" target="_blank" rel="noopener noreferrer">Fale no WhatsApp</a>
            <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" data-menu-toggle>☰</button>
        </div>
    </div>

    <div class="mobile-panel" data-mobile-panel>
        <div class="container mobile-card">
            <a href="index.php">Início</a>
            <a href="servicos.php">Serviços</a>
            <a href="projetos.php">Sistemas</a>
            <a href="sobre.php">Sobre</a>
            <a href="contato.php">Contato</a>
            <a class="mobile-cta" href="<?= bd_h(bd_whatsapp_link('Olá, Bacuri Digital! Quero conhecer os sistemas atualizados.')) ?>" target="_blank" rel="noopener noreferrer">💬 Fale no WhatsApp</a>
        </div>
    </div>
</header>
<main>
    <?php
}

function bd_page_end(): void
{
    global $bdSite;
    ?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="footer-brand" href="index.php">Bacuri Digital</a>
            <p>Sistemas, sites e soluções digitais para empresas que precisam vender melhor, organizar processos e crescer com presença profissional.</p>
        </div>
        <div>
            <h3>Sistemas</h3>
            <a href="projetos.php#comandaria-express">Comandaria Express</a>
            <a href="projetos.php#orcamentaria-express">Orçamentaria Express</a>
            <a href="projetos.php#condominaria-express">Condominaria Express</a>
            <a href="projetos.php#salonaria-express">Salonaria Express</a>
        </div>
        <div>
            <h3>Contato</h3>
            <a href="mailto:<?= bd_h($bdSite['email']) ?>"><?= bd_h($bdSite['email']) ?></a>
            <a href="<?= bd_h(bd_whatsapp_link('Olá, Bacuri Digital! Vim pelo site institucional.')) ?>" target="_blank" rel="noopener noreferrer">WhatsApp <?= bd_h($bdSite['phone']) ?></a>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?= date('Y') ?> Bacuri Digital. Todos os direitos reservados.</span>
        <span>Tecnologia que impulsiona seu negócio.</span>
    </div>
</footer>
<script src="assets/js/site.js?v=20260525"></script>
</body>
</html>
    <?php
}

function bd_system_card(array $system, bool $featured = false): void
{
    $features = $system['features'] ?? [];
    $href = $system['url'] ?? '#contato';
    $isInternal = str_starts_with($href, '#') || str_starts_with($href, 'projetos.php') || str_starts_with($href, 'contato.php');
    $target = $isInternal ? '' : ' target="_blank" rel="noopener noreferrer"';
    ?>
    <article class="system-card <?= $featured ? 'system-card-featured' : '' ?>" id="<?= bd_h($system['slug']) ?>">
        <div class="system-top">
            <span class="system-icon" aria-hidden="true"><?= bd_h($system['icon']) ?></span>
            <span class="system-tag <?= bd_h($system['tag_class']) ?>"><?= bd_h($system['tag']) ?></span>
        </div>
        <p class="system-market"><?= bd_h($system['market']) ?></p>
        <h3><?= bd_h($system['name']) ?></h3>
        <p class="system-headline"><?= bd_h($system['headline']) ?></p>
        <p><?= bd_h($system['description']) ?></p>
        <div class="feature-list">
            <?php foreach ($features as $feature): ?>
                <span><?= bd_h($feature) ?></span>
            <?php endforeach; ?>
        </div>
        <a class="card-link" href="<?= bd_h($href) ?>"<?= $target ?>><?= bd_h($system['button']) ?> →</a>
    </article>
    <?php
}

function bd_section_header(string $eyebrow, string $title, string $description = ''): void
{
    ?>
    <div class="section-head">
        <span class="eyebrow"><?= bd_h($eyebrow) ?></span>
        <h2><?= bd_h($title) ?></h2>
        <?php if ($description !== ''): ?>
            <p><?= bd_h($description) ?></p>
        <?php endif; ?>
    </div>
    <?php
}
