document.addEventListener('DOMContentLoaded', () => {
  const alvo = (el, atributo) => document.getElementById(el.getAttribute(atributo));

  // Links sem destino (apenas agrupam submenus) não devem rolar a página.
  document.querySelectorAll('.dynamika-menu-nav-forest a[data-menu-void]').forEach((el) => {
    el.addEventListener('click', (event) => event.preventDefault());
  });

  document.querySelectorAll('[data-menu-open]').forEach((el) => el.addEventListener('click', (event) => {
    event.preventDefault();
    const menu = alvo(el, 'data-menu-open');
    if (menu) menu.style.display = 'block';
  }));

  document.querySelectorAll('[data-menu-close]').forEach((el) => el.addEventListener('click', (event) => {
    event.preventDefault();
    const menu = alvo(el, 'data-menu-close');
    if (menu) menu.style.display = 'none';
  }));

  document.querySelectorAll('[data-menu-toggle]').forEach((el) => el.addEventListener('click', (event) => {
    event.preventDefault();
    const menu = alvo(el, 'data-menu-toggle');
    if (menu) menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
  }));
});
