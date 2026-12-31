(function () {
  'use strict';
  if (!window.HTMLDialogElement || typeof HTMLDialogElement.prototype.showModal !== 'function') return;

  const links = Array.from(document.querySelectorAll('.systems-grid .system-card figure a[href]')).filter(link => {
    try {
      const url = new URL(link.href, location.href);
      return url.origin === location.origin && /\/assets\/img\/(?:sistemas|projetos-v1)\/.+\.(?:webp|png|jpe?g|gif|svg)$/i.test(url.pathname) && !!link.querySelector('img');
    } catch (_) { return false; }
  });
  if (!links.length) return;

  const dialog = document.createElement('dialog');
  dialog.id = 'bd-image-dialog';
  dialog.className = 'bd-image-dialog';
  dialog.setAttribute('aria-labelledby', 'bd-image-title');
  dialog.innerHTML = '<div class="bd-image-panel"><header class="bd-image-header"><h2 id="bd-image-title"></h2><button type="button" class="bd-image-close" aria-label="Fechar imagem ampliada" autofocus>×</button></header><div class="bd-image-content"><img class="bd-image-full" alt=""><p class="bd-image-status" role="status" hidden></p></div><footer class="bd-image-footer"><span class="bd-image-caption"></span><a class="bd-image-original" target="_blank" rel="noopener noreferrer">Imagem original ↗</a></footer></div>';
  document.body.append(dialog);
  const panel = dialog.querySelector('.bd-image-panel');
  const image = dialog.querySelector('.bd-image-full');
  const status = dialog.querySelector('.bd-image-status');
  const title = dialog.querySelector('#bd-image-title');
  const caption = dialog.querySelector('.bd-image-caption');
  const original = dialog.querySelector('.bd-image-original');
  const close = dialog.querySelector('.bd-image-close');
  let trigger = null;
  let generation = 0;
  let locked = false;

  function unlock() {
    if (locked) document.documentElement.classList.remove('bd-image-open');
    locked = false;
  }
  function open(link, activatedBy = link) {
    if (dialog.open) return;
    trigger = activatedBy;
    const card = link.closest('.system-card');
    const heading = card && card.querySelector('h3');
    const source = link.querySelector('img');
    const figcaption = link.closest('figure').querySelector('figcaption');
    title.textContent = heading ? heading.textContent.trim() : 'Imagem ampliada';
    caption.textContent = figcaption ? figcaption.textContent.trim().replace(/\s*[·•]\s*Ampliar tela\s*$/i, '') : '';
    image.alt = source.alt || title.textContent;
    original.href = link.href;
    status.textContent = 'Carregando imagem…';
    status.hidden = false;
    image.hidden = true;

    const ticket = ++generation;
    image.onload = function () {
      if (ticket !== generation || !dialog.open) return;
      image.hidden = false;
      status.hidden = true;
    };
    image.onerror = function () {
      if (ticket !== generation || !dialog.open) return;
      image.hidden = true;
      status.textContent = 'Não foi possível carregar a imagem. Use o link Imagem original para tentar novamente.';
      status.hidden = false;
    };
    try {
      dialog.showModal();
    } catch (_) {
      trigger = null;
      return false;
    }
    locked = !document.documentElement.classList.contains('bd-image-open');
    document.documentElement.classList.add('bd-image-open');
    close.focus({preventScroll:true});
    image.src = link.href;
    if (image.complete && image.naturalWidth > 0) image.onload();
    return true;
  }

  for (const link of links) {
    link.setAttribute('aria-haspopup', 'dialog');
    link.setAttribute('aria-controls', dialog.id);
    link.addEventListener('click', event => {
      if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      if (open(link)) event.preventDefault();
    });
    const figcaption = link.closest('figure').querySelector('figcaption');
    if (figcaption) {
      const label = figcaption.textContent.trim().replace(/\s*[·•]\s*Ampliar tela\s*$/i, '');
      const captionButton = document.createElement('button');
      captionButton.type = 'button';
      captionButton.className = 'bd-image-expand';
      captionButton.textContent = 'Ampliar tela';
      captionButton.setAttribute('aria-haspopup', 'dialog');
      captionButton.setAttribute('aria-controls', dialog.id);
      captionButton.addEventListener('click', () => { if (!open(link, captionButton)) window.open(link.href, '_blank', 'noopener'); });
      figcaption.textContent = label + ' · ';
      figcaption.append(captionButton);
    }
  }
  close.addEventListener('click', () => dialog.close());
  let outsideStart = false;
  dialog.addEventListener('pointerdown', event => { outsideStart = !panel.contains(event.target); });
  dialog.addEventListener('click', event => {
    if (outsideStart && !panel.contains(event.target)) dialog.close();
    outsideStart = false;
  });
  dialog.addEventListener('close', () => {
    ++generation;
    image.onload = null;
    image.onerror = null;
    image.removeAttribute('src');
    unlock();
    if (trigger && trigger.isConnected) trigger.focus({preventScroll:true});
    trigger = null;
  });
})();
