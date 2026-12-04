const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav nav');
menuButton?.addEventListener('click', () => {
  const open = menuButton.getAttribute('aria-expanded') !== 'true';
  menuButton.setAttribute('aria-expanded', String(open));
  nav.classList.toggle('is-open', open);
});
nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
  nav.classList.remove('is-open');
  menuButton?.setAttribute('aria-expanded', 'false');
}));

const copyButton = document.querySelector('[data-copy]');
const toast = document.querySelector('.toast');
copyButton?.addEventListener('click', async () => {
  const address = copyButton.dataset.copy;
  try {
    await navigator.clipboard.writeText(address);
    toast.textContent = 'KILROY CONTRACT ADDRESS COPIED';
  } catch {
    toast.textContent = 'COPY THE CONTRACT ADDRESS: CFYhdWXsYfS7swnJgHRwb5toTHMEQD7Ljd5gGwKLpump';
  }
  toast.classList.add('is-visible');
  window.setTimeout(() => toast.classList.remove('is-visible'), 2800);
});
