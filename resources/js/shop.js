const slider = document.querySelector('[data-slider]');
const nextButton = slider?.querySelector('[data-slide-next]');
if (nextButton) {
    const slides = [...slider.querySelectorAll('[data-slide-item]')];
    const still = matchMedia('(prefers-reduced-motion: reduce)');
    const mouse = matchMedia('(hover: hover)');
    let timer;
    function showNext() {
        const next = (slides.findIndex(slide => !slide.inert) + 1) % slides.length;
        slides.forEach((slide, index) => slide.inert = index !== next);
    }
    function restart() {
        clearInterval(timer);
        timer = setInterval(() => {
            // Tạm dừng khi khách đang rê chuột, dùng bàn phím trong hero, chuyển tab hoặc tắt hiệu ứng động.
            const busy = (mouse.matches && slider.matches(':hover')) || slider.querySelector(':focus-visible');
            if (!busy && !document.hidden && !still.matches) showNext();
        }, 5000);
    }
    nextButton.addEventListener('click', () => { showNext(); restart(); });
    restart();
}

const categoryCards = document.querySelector('#category-cards');
if (categoryCards) {
    const buttons = document.querySelectorAll('[data-category-step]');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    function updateArrows() {
        const remaining = categoryCards.scrollWidth - categoryCards.clientWidth - categoryCards.scrollLeft;
        buttons.forEach(button => {
            button.hidden = button.dataset.categoryStep === '1' ? remaining <= 1 : categoryCards.scrollLeft <= 1;
        });
    }
    buttons.forEach(button => button.addEventListener('click', () => {
        const step = categoryCards.firstElementChild.offsetWidth + parseFloat(getComputedStyle(categoryCards).columnGap);
        categoryCards.scrollBy({
            left: step * Number(button.dataset.categoryStep),
            behavior: reducedMotion.matches ? 'instant' : 'smooth',
        });
    }));
    categoryCards.addEventListener('scroll', updateArrows, {passive: true});
    new ResizeObserver(updateArrows).observe(categoryCards);
    updateArrows();
}

const filters = document.querySelector('.filters');
if (filters) {
    const desktop = matchMedia('(min-width: 64rem)');
    filters.open = desktop.matches;
    desktop.addEventListener('change', () => filters.open = desktop.matches);
}

document.querySelectorAll('[data-search]').forEach(form => {
    const input = form.querySelector('input');
    const results = form.querySelector('[data-results]');
    let timer;
    let controller;
    function clear() {
        clearTimeout(timer);
        controller?.abort();
        results.replaceChildren();
    }
    input.addEventListener('input', () => {
        clear();
        if (!input.value.trim()) return;
        timer = setTimeout(async () => {
            controller = new AbortController();
            try {
                const response = await fetch(form.dataset.search + '?q=' + encodeURIComponent(input.value), {
                    signal: controller.signal, headers: {Accept: 'application/json'},
                });
                if (!response.ok) return;
                for (const product of await response.json()) {
                    const link = document.createElement('a');
                    link.className = 'flex items-center gap-3 p-3 text-sm hover:bg-surface';
                    link.href = product.url;
                    const image = new Image();
                    image.src = product.image;
                    image.alt = '';
                    image.className = 'w-10 rounded';
                    link.append(image, product.name);
                    results.append(link);
                }
            } catch {
                // The search form also works without suggestions.
            }
        }, 220);
    });
    document.addEventListener('click', e => { if (!form.contains(e.target)) clear(); });
    form.addEventListener('keydown', e => { if (e.key === 'Escape') clear(); });
});

const panel = document.querySelector('[data-panel]');
const content = panel?.querySelector('[data-content]');
const parse = html => new DOMParser().parseFromString(html, 'text/html');
const money = value => Number(value).toLocaleString('vi-VN') + ' đ';

function openCart(node) {
    content.replaceChildren(node);
    if (!panel.open) panel.showModal();
    panel.scrollTop = 0;
    document.querySelector('[data-count]').textContent = Number(node.dataset.items) || '';
    document.querySelector('[data-cart-notice]')?.removeAttribute('hidden');
}

document.addEventListener('click', async event => {
    const target = event.target;
    const detail = target.closest('[data-detail]');
    if (detail && target.closest('[data-photo]')) {
        detail.querySelector('[data-main]').src = target.closest('[data-photo]').querySelector('img').src;
    }
    if (detail && target.matches('[data-step]')) {
        const input = detail.querySelector('[name=quantity]');
        if (target.dataset.step === '1') input.stepUp();
        else input.stepDown();
    }
    const trigger = target.closest('[data-preview]');
    if (!trigger || !panel || event.ctrlKey || event.metaKey) return;
    event.preventDefault();
    try {
        const response = await fetch(trigger.dataset.preview);
        if (!response.ok) throw new Error();
        const node = parse(await response.text()).querySelector('[data-items]');
        if (!node) throw new Error();
        openCart(node);
    } catch {
        location.assign(trigger.href);
    }
});

document.addEventListener('change', event => {
    const radio = event.target;
    if (!radio.matches('[data-buy] [name=variant_id]')) return;
    const detail = radio.closest('[data-detail]');
    const {price, original, stock} = radio.dataset;
    detail.querySelector('strong[data-price]').textContent = money(price);
    detail.querySelector('s[data-original]').textContent = price === original ? '' : money(original);
    detail.querySelector('span[data-stock]').textContent = 'Còn ' + stock + ' sản phẩm';
    const input = detail.querySelector('[name=quantity]');
    input.max = Math.min(1000, Number(stock));
    input.value = Math.min(Number(input.value) || 1, Number(input.max));
    detail.querySelector('[data-error]').textContent = '';
});

document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.matches('[data-buy]') || event.submitter?.name === 'checkout' || !panel) return;
    event.preventDefault();
    const buttons = form.querySelectorAll('button:not([type=button])');
    if (form.dataset.pending) return;
    form.dataset.pending = '1';
    buttons.forEach(button => button.disabled = true);
    const error = form.querySelector('[data-error]');
    error.textContent = '';
    try {
        const response = await fetch(form.action, {method: 'POST', body: new FormData(form), headers: {Accept:'application/json'}});
        const data = await response.json();
        if (!response.ok) {
            error.textContent = data.message || 'Không thể thêm sản phẩm. Vui lòng tải lại trang.';
            return;
        }
        openCart(parse(data.html).querySelector('[data-items]'));
    } catch {
        error.textContent = 'Hãy kiểm tra giỏ hàng trước khi thử lại.';
    } finally {
        delete form.dataset.pending;
        buttons.forEach(button => button.disabled = false);
    }
});

const add = document.querySelector('[data-add-variant]');
let nextRow = Date.now();
add?.addEventListener('click', () => {
    const container = document.querySelector('[data-variants]');
    const template = document.getElementById('variant-template');
    container.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__ROW__', String(nextRow++)));
    container.lastElementChild.querySelector('input').focus();
});
