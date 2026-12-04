import './bootstrap';

const formatNaira = (amount) => new Intl.NumberFormat('en-NG', { maximumFractionDigits: 0 }).format(amount);
let cartNoticeTimer;

const showCartNotice = (message) => {
    let notice = document.querySelector('[data-cart-status]');
    if (!notice) {
        notice = document.createElement('p');
        notice.className = 'cart-ajax-status';
        notice.setAttribute('role', 'status');
        notice.dataset.cartStatus = '';
        document.body.append(notice);
    }
    notice.textContent = message;
    notice.hidden = false;
    clearTimeout(cartNoticeTimer);
    cartNoticeTimer = window.setTimeout(() => { notice.hidden = true; }, 2600);
};

const updateCartCounters = (count) => {
    document.querySelectorAll('[data-cart-count]').forEach((node) => { node.textContent = count; });
};

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-cart-add], form[data-cart-update], form[data-cart-remove]');
    if (!form) return;

    event.preventDefault();
    if (form.dataset.busy === 'true') return;
    form.dataset.busy = 'true';
    const button = form.querySelector('button[type="submit"]');
    if (button) button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form),
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Could not update your cart. Please try again.');

        updateCartCounters(result.cartCount);
        if (form.matches('[data-cart-add]')) {
            showCartNotice(result.message);
            if (button) {
                const original = button.dataset.originalLabel || button.innerHTML;
                button.dataset.originalLabel = original;
                button.textContent = 'Added ✓';
                window.setTimeout(() => { button.innerHTML = original; button.disabled = false; }, 1100);
            }
        }

        if (form.matches('[data-cart-update]')) {
            const item = form.closest('[data-cart-item]');
            const lineTotal = item?.querySelector('[data-line-total]');
            const subtotal = document.querySelector('[data-cart-subtotal]');
            const decreaseButton = form.querySelector('[data-quantity-step="-1"]');
            if (lineTotal) lineTotal.textContent = `₦${formatNaira(result.lineTotal)}`;
            if (subtotal) subtotal.textContent = `₦${formatNaira(result.subtotal)}`;
            if (decreaseButton) decreaseButton.disabled = Number(result.quantity) <= 1;
            showCartNotice(result.message);
        }

        if (form.matches('[data-cart-remove]')) {
            form.closest('[data-cart-item]')?.remove();
            const subtotal = document.querySelector('[data-cart-subtotal]');
            if (subtotal) subtotal.textContent = `₦${formatNaira(result.subtotal)}`;
            if (document.querySelectorAll('[data-cart-item]').length === 0) {
                const layout = document.querySelector('[data-cart-layout]');
                const empty = document.querySelector('[data-cart-empty]');
                if (layout) layout.hidden = true;
                if (empty) empty.hidden = false;
            }
            showCartNotice(result.message);
        }
    } catch (error) {
        showCartNotice(error.message || 'Could not update your cart. Please try again.');
        if (button) button.disabled = false;
    } finally {
        form.dataset.busy = 'false';
        if (button && !form.matches('[data-cart-add]')) button.disabled = false;
    }
});

document.addEventListener('click', (event) => {
    const stepButton = event.target.closest('[data-quantity-step]');
    if (!stepButton) return;
    const form = stepButton.closest('[data-cart-update]');
    const input = form?.querySelector('input[name="quantity"]');
    if (!form || !input || form.dataset.busy === 'true') return;
    input.value = Math.min(99, Math.max(1, Number(input.value || 1) + Number(stepButton.dataset.quantityStep)));
    const decreaseButton = form.querySelector('[data-quantity-step="-1"]');
    if (decreaseButton) decreaseButton.disabled = Number(input.value) <= 1;
    form.requestSubmit();
});

document.addEventListener('change', (event) => {
    if (!event.target.matches('[data-cart-update] input[name="quantity"]')) return;
    event.target.closest('[data-cart-update]').requestSubmit();
});

const sectionNav = document.querySelector('[data-section-nav]');
if (sectionNav) {
    const links = [...sectionNav.querySelectorAll('[data-section-link]')];
    const sections = links.map((link) => document.getElementById(link.hash.slice(1))).filter(Boolean);
    const setActiveSection = (id) => {
        links.forEach((link) => {
            const active = link.hash === `#${id}`;
            link.classList.toggle('is-active', active);
            if (active) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    };

    links.forEach((link) => link.addEventListener('click', () => setActiveSection(link.hash.slice(1))));
    let scrollScheduled = false;
    window.addEventListener('scroll', () => {
        if (scrollScheduled) return;
        scrollScheduled = true;
        window.requestAnimationFrame(() => {
            const marker = (document.querySelector('.shop-header')?.offsetHeight ?? 0) + 40;
            let current = null;
            sections.forEach((section) => {
                if (section.getBoundingClientRect().top <= marker) current = section;
            });
            if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 4) current = sections.at(-1);
            if (current) setActiveSection(current.id);
            scrollScheduled = false;
        });
    }, { passive: true });
    if (window.location.hash) setActiveSection(window.location.hash.slice(1));
}
