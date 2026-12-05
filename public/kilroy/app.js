const menuButton = document.querySelector('.menu-toggle');
const nav = document.querySelector('.site-header nav');

menuButton?.addEventListener('click', () => {
  const open = menuButton.getAttribute('aria-expanded') !== 'true';
  menuButton.setAttribute('aria-expanded', String(open));
  menuButton.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
  nav?.classList.toggle('is-open', open);
});

nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
  nav.classList.remove('is-open');
  menuButton?.setAttribute('aria-expanded', 'false');
  menuButton?.setAttribute('aria-label', 'Open navigation');
}));

const toast = document.querySelector('.toast');
let toastTimer;
const showToast = message => {
  if (!toast) return;
  toast.textContent = message;
  toast.classList.add('is-visible');
  window.clearTimeout(toastTimer);
  toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 2600);
};

const copyAddress = async address => {
  try {
    if (navigator.clipboard?.writeText) {
      await navigator.clipboard.writeText(address);
    } else {
      throw new Error('Clipboard API unavailable');
    }
  } catch {
    const field = document.createElement('textarea');
    field.value = address;
    field.setAttribute('readonly', '');
    field.style.position = 'fixed';
    field.style.opacity = '0';
    document.body.append(field);
    field.select();
    document.execCommand('copy');
    field.remove();
  }
  showToast('KILROY CONTRACT COPIED');
};

document.querySelectorAll('[data-copy]').forEach(button => {
  button.addEventListener('click', () => copyAddress(button.dataset.copy));
});

const tokenAddress = 'CFYhdWXsYfS7swnJgHRwb5toTHMEQD7Ljd5gGwKLpump';
const apiUrl = `https://api.dexscreener.com/token-pairs/v1/solana/${tokenAddress}`;
const fields = Object.fromEntries([...document.querySelectorAll('[data-stat]')].map(node => [node.dataset.stat, node]));
const marketStatus = document.querySelector('#market-status');
const chartFrame = document.querySelector('#chart-frame');
const dexLink = document.querySelector('#dex-link');

const compactUsd = value => {
  const number = Number(value);
  if (!Number.isFinite(number)) return '—';
  if (Math.abs(number) < 0.01 && number !== 0) {
    return `$${number.toLocaleString('en-US', { minimumFractionDigits: 6, maximumFractionDigits: 10 })}`;
  }
  return new Intl.NumberFormat('en-US', {
    style: 'currency', currency: 'USD', notation: 'compact', maximumFractionDigits: 2
  }).format(number);
};

const setStat = (name, value) => {
  if (fields[name]) fields[name].textContent = value;
};

const loadMarketData = async () => {
  if (!marketStatus) return;
  marketStatus.textContent = 'TUNING IN...';

  try {
    const response = await fetch(apiUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
    if (!response.ok) throw new Error(`DexScreener returned ${response.status}`);

    const pairs = await response.json();
    const tokenPairs = Array.isArray(pairs)
      ? pairs.filter(pair => pair.chainId === 'solana' && pair.baseToken?.address?.toLowerCase() === tokenAddress.toLowerCase())
      : [];
    const pair = tokenPairs.sort((a, b) => Number(b.liquidity?.usd || 0) - Number(a.liquidity?.usd || 0))[0];
    if (!pair) throw new Error('No indexed Kilroy pair found');

    setStat('price', compactUsd(pair.priceUsd));
    setStat('marketCap', compactUsd(pair.marketCap));
    setStat('liquidity', compactUsd(pair.liquidity?.usd));
    setStat('volume', compactUsd(pair.volume?.h24));
    setStat('fdv', compactUsd(pair.fdv));
    const change = Number(pair.priceChange?.h24);
    setStat('change', Number.isFinite(change) ? `${change > 0 ? '+' : ''}${change.toFixed(2)}%` : '—');
    marketStatus.textContent = `LIVE · ${String(pair.dexId || 'DEX').toUpperCase()}`;

    if (pair.url && dexLink) dexLink.href = pair.url;
    if (pair.pairAddress && chartFrame) {
      const iframe = document.createElement('iframe');
      iframe.title = 'Kilroy live DexScreener chart';
      iframe.loading = 'lazy';
      iframe.referrerPolicy = 'no-referrer';
      iframe.src = `https://dexscreener.com/solana/${encodeURIComponent(pair.pairAddress)}?embed=1&theme=dark&trades=0&info=0`;
      chartFrame.replaceChildren(iframe);
      chartFrame.classList.add('has-chart');
    }
  } catch (error) {
    marketStatus.textContent = 'SIGNAL LOST';
    if (chartFrame && !chartFrame.classList.contains('has-chart')) {
      const label = chartFrame.querySelector('span');
      if (label) label.textContent = 'DATA UNAVAILABLE · OPEN DEXSCREENER';
    }
  }
};

loadMarketData();
window.setInterval(loadMarketData, 60_000);

const runner = document.querySelector('.kilroy-runner');
let runnerAnimation;
let resizeTimer;

const startKilroyLoop = () => {
  if (!runner || !runner.animate || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  runnerAnimation?.cancel();

  const viewportWidth = window.innerWidth;
  const viewportHeight = window.innerHeight;
  const scale = viewportWidth <= 640 ? 0.72 : 1;
  const width = runner.offsetWidth * scale;
  const height = runner.offsetHeight * scale;
  const bottom = viewportHeight - height + 12;
  const middle = (viewportHeight - height) * 0.52;
  const topOutside = -height - 20;
  const center = (viewportWidth - width) / 2;
  const bottomStart = viewportWidth * 0.17;
  const outsideLeft = -width - 20;
  const leftEntrance = -width + 24;
  const outsideRight = viewportWidth + 24;
  const rightEntrance = viewportWidth - width + 24;

  const pose = (offset, x, y, rotation = 0) => ({
    offset,
    transform: `translate3d(${x}px, ${y}px, 0) rotate(${rotation}deg) scale(${scale})`
  });

  const path = [
    pose(0, bottomStart, bottom + 65),
    pose(0.035, bottomStart, bottom),
    pose(0.14, viewportWidth + 24, bottom),
    pose(0.17, viewportWidth + 24, middle),
    pose(0.21, rightEntrance, middle),
    pose(0.32, center, middle),
    pose(0.42, outsideLeft, middle, 720),
    pose(0.445, outsideLeft, middle, 720),
    pose(0.46, leftEntrance, middle, 720),
    pose(0.57, center, middle, 720),
    pose(0.67, center, topOutside, 720),
    pose(0.70, center, topOutside, 720),
    pose(0.75, outsideLeft, topOutside, 1080),
    pose(0.78, 12, -height + 24, 1080),
    pose(0.92, 12, bottom, 1080),
    pose(0.97, bottomStart, bottom, 1080),
    pose(0.985, bottomStart, bottom, 1080),
    pose(1, bottomStart, bottom + 65, 1080)
  ];

  runnerAnimation = runner.animate(path, {
    duration: 28_000,
    iterations: Infinity,
    easing: 'linear'
  });
};

startKilroyLoop();
window.addEventListener('resize', () => {
  window.clearTimeout(resizeTimer);
  resizeTimer = window.setTimeout(startKilroyLoop, 180);
});
