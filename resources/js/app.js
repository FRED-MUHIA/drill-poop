import './bootstrap';
import { createApp, nextTick } from 'vue';
import Homepage from './components/Homepage.vue';

const readHomepageProps = () => {
    const source = document.getElementById('homepage-props');

    if (!source) {
        return {};
    }

    try {
        return JSON.parse(source.textContent || '{}');
    } catch {
        return {};
    }
};

const initMenu = () => {
    const toggle = document.getElementById('menuToggle');
    const links = document.getElementById('menuLinks');

    if (!toggle || !links) {
        return;
    }

    toggle.addEventListener('click', () => {
        document.body.classList.toggle('nav-open');
    });

    links.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            document.body.classList.remove('nav-open');
        });
    });
};

const initReveal = () => {
    document.body.classList.add('js-animate');
    document.body.classList.add('page-loaded');

    const revealTargets = document.querySelectorAll('[data-reveal]');

    if (!('IntersectionObserver' in window)) {
        revealTargets.forEach((target) => target.classList.add('is-visible'));
        return;
    }

    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );

    revealTargets.forEach((target) => revealObserver.observe(target));
};

const initImageSliders = () => {
    document.querySelectorAll('[data-image-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-slider-dot]'));
        const price = slider.querySelector('[data-slider-price]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const interval = Number.parseInt(slider.dataset.interval || '5500', 10);
        let activeIndex = Math.max(0, slides.findIndex((slide) => slide.classList.contains('active')));
        let timer;

        if (slides.length < 2) return;

        const showSlide = (nextIndex) => {
            activeIndex = (nextIndex + slides.length) % slides.length;

            slides.forEach((slide, index) => {
                const isActive = index === activeIndex;
                slide.classList.toggle('active', isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });

            dots.forEach((dot, index) => {
                const isActive = index === activeIndex;
                dot.classList.toggle('active', isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });

            if (price && slides[activeIndex].dataset.slidePrice) {
                price.textContent = slides[activeIndex].dataset.slidePrice;
            }
        };

        const stopAutoplay = () => window.clearInterval(timer);
        const startAutoplay = () => {
            stopAutoplay();
            if (!reducedMotion) timer = window.setInterval(() => showSlide(activeIndex + 1), interval);
        };

        dots.forEach((dot, index) => dot.addEventListener('click', () => {
            showSlide(index);
            startAutoplay();
        }));

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) stopAutoplay();
            else startAutoplay();
        });

        showSlide(activeIndex);
        startAutoplay();
    });
};

const initShopCart = () => {
    const storageKey = 'drillpop-cart';
    const drawer = document.getElementById('cartDrawer');
    const backdrop = document.getElementById('cartBackdrop');
    const trigger = document.getElementById('cartTrigger');
    const closeButton = document.getElementById('cartClose');
    const itemsElement = document.getElementById('cartItems');
    const footer = document.getElementById('cartFooter');
    const countElement = document.getElementById('cartCount');
    const subtotalElement = document.getElementById('cartSubtotal');
    const toast = document.getElementById('shopToast');

    if (!drawer || !itemsElement) return;

    const cartCopy = {
        emptyTitle: drawer.dataset.emptyTitle || 'Your cart is ready',
        emptyText: drawer.dataset.emptyText || 'Add a few dependable tools and they will show up here.',
        checkoutEmail: drawer.dataset.checkoutEmail || 'orders@drillpop.com',
        checkoutSubject: drawer.dataset.checkoutSubject || 'Drillpop product order',
        checkoutIntro: drawer.dataset.checkoutIntro || 'Hello Drillpop, I would like to order:',
        checkoutTotalLabel: drawer.dataset.checkoutTotalLabel || 'Estimated subtotal:',
        addedSuffix: drawer.dataset.addedSuffix || 'added to your cart',
    };

    const readCart = () => {
        try {
            const stored = JSON.parse(localStorage.getItem(storageKey) || '[]');
            return Array.isArray(stored) ? stored : [];
        } catch {
            return [];
        }
    };

    let cart = readCart();
    let toastTimer;

    const escapeHtml = (value) => String(value).replace(/[&<>'"]/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        "'": '&#039;',
        '"': '&quot;',
    })[character]);

    const formatMoney = (value) => `KSH ${new Intl.NumberFormat('en-KE', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value)}`;

    const saveCart = () => {
        try {
            localStorage.setItem(storageKey, JSON.stringify(cart));
        } catch {
            // The cart remains usable for this page view when storage is unavailable.
        }
    };

    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('show'), 2200);
    };

    const openCart = () => {
        drawer.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
        if (backdrop) backdrop.hidden = false;
        document.body.classList.add('cart-open');
        closeButton?.focus();
    };

    const closeCart = () => {
        drawer.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
        if (backdrop) backdrop.hidden = true;
        document.body.classList.remove('cart-open');
    };

    const renderCart = () => {
        const itemCount = cart.reduce((sum, item) => sum + item.quantity, 0);
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        if (countElement) countElement.textContent = itemCount > 99 ? '99+' : String(itemCount);
        if (subtotalElement) subtotalElement.textContent = formatMoney(subtotal);

        if (cart.length === 0) {
            itemsElement.innerHTML = `
                <div class="cart-empty">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <h3>${escapeHtml(cartCopy.emptyTitle)}</h3>
                    <p>${escapeHtml(cartCopy.emptyText)}</p>
                </div>`;
            if (footer) footer.hidden = true;
            return;
        }

        itemsElement.innerHTML = cart.map((item) => `
            <article class="cart-line" data-cart-slug="${escapeHtml(item.slug)}">
                <img src="${escapeHtml(item.image)}" alt="">
                <div>
                    <h3>${escapeHtml(item.name)}</h3>
                    <p>${formatMoney(item.price * item.quantity)}</p>
                    <div class="cart-line-controls" aria-label="Quantity for ${escapeHtml(item.name)}">
                        <button type="button" data-cart-action="decrease" aria-label="Decrease quantity">−</button>
                        <span>${item.quantity}</span>
                        <button type="button" data-cart-action="increase" aria-label="Increase quantity">+</button>
                    </div>
                </div>
                <button class="cart-remove" type="button" data-cart-action="remove" aria-label="Remove ${escapeHtml(item.name)}"><i class="fa-solid fa-trash-can"></i></button>
            </article>`).join('');

        if (footer) {
            footer.hidden = false;
            const checkout = footer.querySelector('.cart-checkout');
            if (checkout) {
                const summary = cart.map((item) => `${item.quantity}x ${item.name}`).join(', ');
                checkout.href = `mailto:${cartCopy.checkoutEmail}?subject=${encodeURIComponent(cartCopy.checkoutSubject)}&body=${encodeURIComponent(`${cartCopy.checkoutIntro} ${summary}. ${cartCopy.checkoutTotalLabel} ${formatMoney(subtotal)}.`)}`;
            }
        }
    };

    document.querySelectorAll('.add-to-cart').forEach((button) => {
        button.addEventListener('click', () => {
            let product;
            try {
                product = JSON.parse(button.dataset.product || '{}');
            } catch {
                return;
            }

            if (!product.slug || !product.name || !Number.isFinite(Number(product.price))) return;

            const quantitySource = button.dataset.quantitySource
                ? document.getElementById(button.dataset.quantitySource)
                : null;
            const quantity = Math.max(1, Number.parseInt(quantitySource?.value || '1', 10));
            const existing = cart.find((item) => item.slug === product.slug);

            if (existing) {
                existing.quantity += quantity;
            } else {
                cart.push({
                    slug: String(product.slug),
                    name: String(product.name),
                    price: Number(product.price),
                    image: String(product.image || ''),
                    quantity,
                });
            }

            saveCart();
            renderCart();
            showToast(`${product.name} ${cartCopy.addedSuffix}`);
            openCart();
        });
    });

    itemsElement.addEventListener('click', (event) => {
        const actionButton = event.target.closest('[data-cart-action]');
        const line = event.target.closest('[data-cart-slug]');
        if (!actionButton || !line) return;

        const index = cart.findIndex((item) => item.slug === line.dataset.cartSlug);
        if (index < 0) return;

        if (actionButton.dataset.cartAction === 'increase') cart[index].quantity += 1;
        if (actionButton.dataset.cartAction === 'decrease') cart[index].quantity -= 1;
        if (actionButton.dataset.cartAction === 'remove' || cart[index].quantity < 1) cart.splice(index, 1);

        saveCart();
        renderCart();
    });

    trigger?.addEventListener('click', openCart);
    closeButton?.addEventListener('click', closeCart);
    backdrop?.addEventListener('click', closeCart);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer.classList.contains('open')) closeCart();
    });

    renderCart();
};

const homepage = document.getElementById('homepage-app');

if (homepage) {
    createApp(Homepage, readHomepageProps()).mount(homepage);
}

nextTick(() => {
    initMenu();
    initReveal();
    initImageSliders();
    initShopCart();
});
