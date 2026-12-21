(function () {
  const toggle = document.querySelector('[data-menu-toggle]');
  const panel = document.querySelector('[data-mobile-panel]');

  if (toggle && panel) {
    toggle.addEventListener('click', function () {
      const isOpen = panel.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      toggle.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');
    });

    panel.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        panel.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Abrir menu');
      });
    });
  }

  const revealItems = document.querySelectorAll('.reveal, .system-card, .service-card, .project-card, .content-card, .contact-card, .process-card, .advantage-card, .stat-card');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealItems.forEach(function (item) {
      item.classList.add('reveal');
      observer.observe(item);
    });
  } else {
    revealItems.forEach(function (item) { item.classList.add('is-visible'); });
  }

  const contactForm = document.querySelector('[data-whatsapp-form]');
  if (contactForm) {
    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();
      const data = new FormData(contactForm);
      const nome = (data.get('nome') || '').toString().trim();
      const empresa = (data.get('empresa') || '').toString().trim();
      const interesse = (data.get('interesse') || '').toString().trim();
      const mensagem = (data.get('mensagem') || '').toString().trim();
      const partes = [
        'Olá, Bacuri Digital! Quero conversar sobre um projeto.',
        nome ? 'Nome: ' + nome : '',
        empresa ? 'Empresa: ' + empresa : '',
        interesse ? 'Interesse: ' + interesse : '',
        mensagem ? 'Mensagem: ' + mensagem : ''
      ].filter(Boolean);
      window.open('https://wa.me/5571993143374?text=' + encodeURIComponent(partes.join('\n')), '_blank', 'noopener');
    });
  }
})();
