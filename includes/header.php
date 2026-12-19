<?php
$pageTitle = $pageTitle ?? 'Bacuri Digital | Sistemas, sites e soluções digitais';
$pageDescription = $pageDescription ?? 'A Bacuri Digital desenvolve sites, sistemas web, plataformas de gestão e soluções digitais sob medida para empresas.';
$pageUrl = $pageUrl ?? 'https://bacuridigital.com/';
$pageActive = $pageActive ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">

  <meta property="og:locale" content="pt_BR">
  <meta property="og:site_name" content="Bacuri Digital">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
  <meta property="og:image" content="https://bacuridigital.com/assets/img/bacuri-digital-og.png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:type" content="image/png">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="twitter:image" content="https://bacuridigital.com/assets/img/bacuri-digital-og.png">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <nav class="nav" aria-label="Navegação principal">
      <a class="brand" href="index.php" aria-label="Bacuri Digital - Início">
        <span class="logo-shine logo-shine-header">
          <img class="brand-logo" src="assets/img/marca-bacuri-digital-header.png" alt="Bacuri Digital">
        </span>
        <div class="brand-copy brand-copy-accessible">
          <strong>Bacuri Digital</strong>
          <span>Sistemas, sites e soluções digitais</span>
        </div>
      </a>

      <div class="nav-links">
        <a class="<?= $pageActive === 'inicio' ? 'active' : '' ?>" href="index.php">Início</a>
        <a class="<?= $pageActive === 'servicos' ? 'active' : '' ?>" href="servicos.php">Serviços</a>
        <a class="<?= $pageActive === 'projetos' ? 'active' : '' ?>" href="projetos.php">Projetos</a>
        <a class="<?= $pageActive === 'sobre' ? 'active' : '' ?>" href="sobre.php">Sobre</a>
        <a class="<?= $pageActive === 'contato' ? 'active' : '' ?>" href="contato.php">Contato</a>
      </div>

      <div class="nav-actions">
        <a class="button button-secondary button-small" href="projetos.php">Ver projetos</a>
        <a class="button button-primary button-small" href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20quero%20conversar%20sobre%20um%20projeto%20com%20a%20Bacuri%20Digital." target="_blank" rel="noopener">Fale no WhatsApp</a>
        <button class="menu-button" id="menuButton" type="button" aria-expanded="false" aria-controls="mobilePanel">☰</button>
      </div>
    </nav>

    <div class="mobile-panel" id="mobilePanel">
      <div class="mobile-menu">
        <a class="<?= $pageActive === 'inicio' ? 'active' : '' ?>" href="index.php">Início</a>
        <a class="<?= $pageActive === 'servicos' ? 'active' : '' ?>" href="servicos.php">Serviços</a>
        <a class="<?= $pageActive === 'projetos' ? 'active' : '' ?>" href="projetos.php">Projetos</a>
        <a class="<?= $pageActive === 'sobre' ? 'active' : '' ?>" href="sobre.php">Sobre</a>
        <a class="<?= $pageActive === 'contato' ? 'active' : '' ?>" href="contato.php">Contato</a>
        <a href="https://wa.me/5571993143374?text=Ol%C3%A1%2C%20quero%20conversar%20sobre%20um%20projeto%20com%20a%20Bacuri%20Digital." target="_blank" rel="noopener">Fale no WhatsApp</a>
      </div>
    </div>
  </div>
</header>