const find = selector => document.querySelector(selector);
const items = [...document.querySelectorAll('article[data-cat]')];
const search = find('input[type=search]');
const normalize = value => value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
let category = 'Todos';
function refresh(){
  let total = 0;
  const query = normalize(search.value.trim());
  for(const item of items){
    item.hidden = (category !== 'Todos' && category !== item.dataset.cat) ||
      !normalize(item.textContent).includes(query);
    if(!item.hidden) total++;
  }
  for(const button of find('#filters').children)
    button.setAttribute('aria-pressed', String(button.textContent === category));
  find('#count').textContent = total ? total + (total === 1 ? ' solução' : ' soluções') :
    'Nenhum resultado. Tente outro termo ou selecione Todos.';
}
for(const name of new Set(['Todos',...items.map(item=>item.dataset.cat)])){
  const button = document.createElement('button');
  button.textContent = name;
  button.onclick = () => { category = name; refresh(); };
  find('#filters').append(button);
}
search.oninput = refresh;
refresh();
const modal = find('dialog');
for(const button of document.querySelectorAll('.photo,#zoom')){
  button.onclick = () => {
    const img = button.querySelector('img');
    modal.querySelector('img').src = img.src;
    modal.querySelector('img').alt = img.alt;
    modal.showModal();
  };
}
modal.onclick = event => { if(event.target === modal) modal.close(); };
if(find('#screen')){
  const slides = [['2.webp','Rede Express · Funil de vendas'],['0.png','Orçamentaria · Painel de oficina'],['5.png','PDV Offline · Frente de caixa'],['1.png','SAC · Vitrine de imóveis']];
  let index = 0;
  function change(delta){
    index = (index + delta + slides.length) % slides.length;
    const [file,title] = slides[index];
    find('#screen').src = 'assets/catalogo/' + file;
    find('#screen').alt = find('#caption').textContent = title;
  }
  find('#prev').onclick = () => change(-1);
  find('#next').onclick = () => change(1);
}
