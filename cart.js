// cart.js – управление всплывающей корзиной + кнопки +/-
//
// Требует:
//  - cart.php (actions: add, remove, list, clear)
//  - элементы в верстке:
//      #cart_button, #cart_popup, #cart_close
//      #cart_items_container, #cart_total, #cart_count
//  - кнопки .add-to-cart data-id / data-name / data-price / data-image

document.addEventListener('DOMContentLoaded', function () {
    const cartFab      = document.getElementById('cart_button');
    const cartOverlay  = document.getElementById('cart_popup');
    const cartClose    = document.getElementById('cart_close');
    const cartCountEl  = document.getElementById('cart_count');
    const cartTotalEl  = document.getElementById('cart_total');
    const itemsCont    = document.getElementById('cart_items_container');

    // ---------- helpers ----------
    function formatRub(value) {
        return Number(value || 0).toLocaleString('ru-RU');
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getItemImageSrc(item) {
        if (item.image_url && String(item.image_url).trim() !== '') {
            return item.image_url;
        }
        if (item.image && String(item.image).trim() !== '') {
            return item.image;
        }
        return 'image.php?id=' + item.product_id;
    }

    function openCart() {
        if (!cartOverlay) return;
        cartOverlay.classList.add('cart-drawer--open');
        fetchCart(); // всегда обновляем при открытии
    }

    function closeCart() {
        if (!cartOverlay) return;
        cartOverlay.classList.remove('cart-drawer--open');
    }

    // ---------- API calls ----------
    function updateCart(action, productId) {
        const body = new URLSearchParams();
        body.set('action', action);
        if (productId) body.set('product_id', productId);

        fetch('cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: body.toString()
        })
            .then(r => r.json())
            .then(updateCartUI)
            .catch(err => {
                console.error('cart error:', err);
            });
    }

    function fetchCart() {
        fetch('cart.php?action=list')
            .then(r => r.json())
            .then(updateCartUI)
            .catch(err => console.error('cart fetch error:', err));
    }

    // ---------- render ----------
    function updateCartUI(data) {
        if (!data || !data.ok) {
            console.warn('cart response not ok', data);
            return;
        }

        if (cartCountEl) {
            cartCountEl.textContent = data.count || 0;
        }
        if (cartTotalEl) {
            cartTotalEl.textContent = formatRub(data.total || 0) + ' ₽';
        }

        renderCartItems(data.items || []);
    }

    function renderCartItems(items) {
        if (!itemsCont) return;

        if (!items || items.length === 0) {
            itemsCont.innerHTML = '<p>Ваша корзина пуста.</p>';
            return;
        }

        const html = items.map(item => {
            const imgSrc = getItemImageSrc(item);

            return `
                <div class="cart-line" data-id="${item.product_id}">
                    <div class="cart-line__thumb">
                        <img src="${imgSrc}" alt="${escapeHtml(item.name)}">
                    </div>
                    <div class="cart-line__info">
                        <div class="cart-line__top">
                            <div class="cart-line__name">
                                ${escapeHtml(item.name)}
                            </div>
                            <button class="cart-line__remove"
                                    type="button"
                                    data-id="${item.product_id}">
                                &times;
                            </button>
                        </div>
                        <div class="cart-line__bottom">
                            <div class="cart-line__qty-controls">
                                <button class="cart-line__btn cart-line__btn--minus"
                                        type="button"
                                        data-id="${item.product_id}">−</button>
                                <span class="cart-line__qty">${item.quantity}</span>
                                <button class="cart-line__btn cart-line__btn--plus"
                                        type="button"
                                        data-id="${item.product_id}">+</button>
                            </div>
                            <span class="cart-line__price">
                                ${formatRub(item.price)} ₽ за услугу
                            </span>
                            <span class="cart-line__subtotal">
                                ${formatRub(item.subtotal)} ₽
                            </span>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        itemsCont.innerHTML = html;
    }

    // ---------- Events ----------

    // Floating cart button
    if (cartFab) {
        cartFab.addEventListener('click', openCart);
    }

    // Close button
    if (cartClose) {
        cartClose.addEventListener('click', closeCart);
    }

    // Click on overlay outside panel => close
    if (cartOverlay) {
        cartOverlay.addEventListener('click', function (e) {
            if (e.target === cartOverlay) {
                closeCart();
            }
        });
    }

    // Delegation for +/- and X inside cart
    if (itemsCont) {
        itemsCont.addEventListener('click', function (e) {
            const plusBtn = e.target.closest('.cart-line__btn--plus');
            if (plusBtn) {
                const id = plusBtn.dataset.id;
                if (id) updateCart('add', id);
                return;
            }

            const minusBtn = e.target.closest('.cart-line__btn--minus');
            if (minusBtn) {
                const id = minusBtn.dataset.id;
                if (id) updateCart('remove', id);
                return;
            }

            const removeBtn = e.target.closest('.cart-line__remove');
            if (removeBtn) {
                const id = removeBtn.dataset.id;
                if (id) updateCart('remove', id);
            }
        });
    }

    // "Add to cart" buttons in catalog / search / detail pages
    document.body.addEventListener('click', function (e) {
        const btn = e.target.closest('.add-to-cart');
        if (!btn) return;

        const loggedAttr = document.body.getAttribute('data-logged');
        if (loggedAttr !== '1') {
            window.location.href = 'login.php';
            return;
        }

        const productId = btn.dataset.id;
        if (!productId) return;

        updateCart('add', productId);
    });

    // initial fetch to sync badge
    fetchCart();
});
