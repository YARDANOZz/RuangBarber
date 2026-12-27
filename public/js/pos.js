(function () {
    'use strict';

    const shell = document.getElementById('posShell');
    if (!shell) {
        return;
    }

    const checkoutUrl = shell.dataset.checkoutUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const cards = Array.from(document.querySelectorAll('[data-pos-product]'));
    const cartItemsEl = document.getElementById('cartItems');
    const cartEmptyEl = document.getElementById('cartEmpty');
    const cartCountEl = document.getElementById('cartCount');
    const totalEl = document.getElementById('cartTotal');
    const paymentInput = document.getElementById('paymentAmount');
    const changeEl = document.getElementById('changeAmount');
    const feedbackEl = document.getElementById('posFeedback');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const clearBtn = document.getElementById('clearCartBtn');
    const searchInput = document.getElementById('posSearch');
    const catButtons = Array.from(document.querySelectorAll('[data-pos-cat]'));
    const emptyCatalogEl = document.getElementById('posEmpty');

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    const formatRp = function (value) {
        return rupiah.format(Number(value) || 0);
    };

    const cart = new Map();
    let activeCategory = 'all';

    function showFeedback(message, type) {
        feedbackEl.textContent = message;
        feedbackEl.className = 'pos-feedback show ' + (type === 'error' ? 'is-error' : 'is-info');
    }

    function hideFeedback() {
        feedbackEl.className = 'pos-feedback';
        feedbackEl.textContent = '';
    }

    function getTotal() {
        let total = 0;
        cart.forEach(function (item) {
            total += item.price * item.qty;
        });
        return total;
    }

    function getItemCount() {
        let count = 0;
        cart.forEach(function (item) {
            count += item.qty;
        });
        return count;
    }

    function updateSummary() {
        const total = getTotal();
        totalEl.textContent = formatRp(total);
        cartCountEl.textContent = getItemCount() + ' item';

        const rawPayment = paymentInput.value;
        const payment = parseFloat(rawPayment);

        if (rawPayment !== '' && !Number.isNaN(payment)) {
            const change = payment - total;
            if (change < 0) {
                changeEl.textContent = 'Pembayaran kurang ' + formatRp(Math.abs(change));
                changeEl.classList.add('text-danger');
            } else {
                changeEl.textContent = formatRp(change);
                changeEl.classList.remove('text-danger');
            }
        } else {
            changeEl.textContent = '—';
            changeEl.classList.remove('text-danger');
        }

        checkoutBtn.disabled = cart.size === 0;
        if (clearBtn) {
            clearBtn.disabled = cart.size === 0;
        }

        document.querySelectorAll('[data-pos-add]').forEach(function (btn) {
            const id = Number(btn.dataset.posAdd);
            const stock = Number(btn.dataset.stock || 0);
            const item = cart.get(id);
            const qty = item ? item.qty : 0;
            btn.disabled = qty >= stock;
            btn.innerHTML = qty > 0
                ? '<i class="bi bi-check2"></i> ' + qty + ' di keranjang'
                : '<i class="bi bi-plus-lg"></i> Tambah';
        });
    }

    function renderCart() {
        if (!cartItemsEl) {
            return;
        }

        cartItemsEl.querySelectorAll('.cart-item').forEach(function (el) {
            el.remove();
        });

        cart.forEach(function (item, id) {
            const row = document.createElement('div');
            row.className = 'cart-item';
            row.innerHTML =
                '<div class="cart-item-info"><strong></strong><small>' + formatRp(item.price) + ' × ' + item.qty + ' = ' + formatRp(item.price * item.qty) + '</small></div>' +
                '<div class="cart-qty">' +
                '<button type="button" data-cart-dec="' + id + '" aria-label="Kurangi jumlah">&minus;</button>' +
                '<span>' + item.qty + '</span>' +
                '<button type="button" data-cart-inc="' + id + '" aria-label="Tambah jumlah">+</button>' +
                '</div>' +
                '<button type="button" class="cart-item-remove" data-cart-remove="' + id + '" aria-label="Hapus produk"><i class="bi bi-trash3"></i></button>';
            row.querySelector('.cart-item-info strong').textContent = item.name;
            cartItemsEl.appendChild(row);
        });

        if (cartEmptyEl) {
            cartEmptyEl.style.display = cart.size === 0 ? 'block' : 'none';
        }

        updateSummary();
    }

    function addToCart(id) {
        const card = cards.find(function (c) {
            return Number(c.dataset.posProduct) === id;
        });

        if (!card) {
            return;
        }

        const stock = Number(card.dataset.stock);
        const existing = cart.get(id);

        if (existing) {
            if (existing.qty >= stock) {
                showFeedback('Stok ' + existing.name + ' hanya tersedia ' + stock + '.', 'error');
                return;
            }
            existing.qty += 1;
        } else {
            if (stock <= 0) {
                showFeedback('Stok produk ini sedang habis.', 'error');
                return;
            }
            cart.set(id, {
                id: id,
                name: card.dataset.name,
                price: Number(card.dataset.price),
                stock: stock,
                qty: 1
            });
        }

        hideFeedback();
        renderCart();
    }

    function setQty(id, qty) {
        const item = cart.get(id);
        if (!item) {
            return;
        }

        if (qty <= 0) {
            cart.delete(id);
        } else if (qty > item.stock) {
            showFeedback('Stok ' + item.name + ' hanya tersedia ' + item.stock + '.', 'error');
            item.qty = item.stock;
        } else {
            item.qty = qty;
        }

        renderCart();
    }

    document.addEventListener('click', function (event) {
        const addBtn = event.target.closest('[data-pos-add]');
        if (addBtn) {
            addToCart(Number(addBtn.dataset.posAdd));
            return;
        }

        const incBtn = event.target.closest('[data-cart-inc]');
        if (incBtn) {
            const item = cart.get(Number(incBtn.dataset.cartInc));
            if (item) {
                setQty(item.id, item.qty + 1);
            }
            return;
        }

        const decBtn = event.target.closest('[data-cart-dec]');
        if (decBtn) {
            const item = cart.get(Number(decBtn.dataset.cartDec));
            if (item) {
                setQty(item.id, item.qty - 1);
            }
            return;
        }

        const removeBtn = event.target.closest('[data-cart-remove]');
        if (removeBtn) {
            cart.delete(Number(removeBtn.dataset.cartRemove));
            hideFeedback();
            renderCart();
            return;
        }

        const quickBtn = event.target.closest('[data-quick-cash]');
        if (quickBtn) {
            const mode = quickBtn.dataset.quickCash;
            paymentInput.value = mode === 'exact' ? String(getTotal()) : String(Number(mode));
            updateSummary();
            paymentInput.focus();
            return;
        }
    });

    paymentInput.addEventListener('input', updateSummary);

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            cart.clear();
            paymentInput.value = '';
            hideFeedback();
            renderCart();
        });
    }

    function applyFilter() {
        const term = (searchInput?.value || '').toLowerCase().trim();
        let visible = 0;

        cards.forEach(function (card) {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const haystack = (card.dataset.name + ' ' + (card.dataset.category || '')).toLowerCase();
            const matchesTerm = term === '' || haystack.includes(term);
            const show = matchesCategory && matchesTerm;
            card.classList.toggle('d-none', !show);
            if (show) {
                visible += 1;
            }
        });

        if (emptyCatalogEl) {
            emptyCatalogEl.classList.toggle('d-none', visible > 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    catButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activeCategory = btn.dataset.posCat;
            catButtons.forEach(function (other) {
                other.classList.toggle('active', other === btn);
            });
            applyFilter();
        });
    });

    checkoutBtn.addEventListener('click', async function () {
        hideFeedback();

        if (cart.size === 0) {
            showFeedback('Keranjang belanja masih kosong.', 'error');
            return;
        }

        const total = getTotal();
        const rawPayment = paymentInput.value;
        const payment = parseFloat(rawPayment);

        if (rawPayment === '' || Number.isNaN(payment) || payment < 0) {
            showFeedback('Masukkan jumlah pembayaran yang valid.', 'error');
            paymentInput.focus();
            return;
        }

        if (payment < total) {
            showFeedback('Jumlah pembayaran kurang ' + formatRp(total - payment) + ' dari total belanja.', 'error');
            paymentInput.focus();
            return;
        }

        const payload = {
            items: Array.from(cart.values()).map(function (item) {
                return { product_id: item.id, quantity: item.qty };
            }),
            payment_amount: payment
        };

        const originalHtml = checkoutBtn.innerHTML;
        checkoutBtn.disabled = true;
        checkoutBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';

        try {
            const response = await fetch(checkoutUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json().catch(function () {
                return {};
            });

            if (!response.ok) {
                const messages = data.errors ? Object.values(data.errors).flat() : [];
                showFeedback(messages[0] || data.message || 'Transaksi gagal diproses.', 'error');
                checkoutBtn.innerHTML = originalHtml;
                updateSummary();
                return;
            }

            window.location.href = data.receipt_url;
        } catch (error) {
            showFeedback('Terjadi kesalahan koneksi. Silakan periksa stok lalu coba lagi.', 'error');
            checkoutBtn.innerHTML = originalHtml;
            updateSummary();
        }
    });

    renderCart();
})();
