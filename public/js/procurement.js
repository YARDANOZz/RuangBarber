(function () {
    'use strict';

    const form = document.getElementById('procurementForm');
    if (!form) {
        return;
    }

    const rowsEl = document.getElementById('procItems');
    const template = document.getElementById('procRowTemplate');
    const addBtn = document.getElementById('addProcRow');
    const totalEl = document.getElementById('procGrandTotal');
    let index = Number(rowsEl.dataset.nextIndex || rowsEl.querySelectorAll('.proc-item-row').length);

    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    const formatRp = function (value) {
        return rupiah.format(Number(value) || 0);
    };

    function updateTotals() {
        let total = 0;

        rowsEl.querySelectorAll('.proc-item-row').forEach(function (row) {
            const qty = parseFloat(row.querySelector('.proc-qty').value) || 0;
            const price = parseFloat(row.querySelector('.proc-price').value) || 0;
            const subtotal = qty * price;
            row.querySelector('.proc-subtotal').textContent = formatRp(subtotal);
            total += subtotal;
        });

        if (totalEl) {
            totalEl.textContent = formatRp(total);
        }
    }

    function addRow() {
        if (!template) {
            return;
        }

        const html = template.innerHTML.replace(/__INDEX__/g, String(index));
        index += 1;

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const row = wrapper.firstElementChild;

        if (row) {
            rowsEl.appendChild(row);
            updateTotals();
        }
    }

    rowsEl.addEventListener('click', function (event) {
        const removeBtn = event.target.closest('.proc-remove');
        if (!removeBtn) {
            return;
        }

        const row = removeBtn.closest('.proc-item-row');
        const rows = rowsEl.querySelectorAll('.proc-item-row');

        if (rows.length <= 1) {
            row.querySelector('.proc-product').value = '';
            row.querySelector('.proc-qty').value = '1';
            row.querySelector('.proc-price').value = '';
        } else {
            row.remove();
        }

        updateTotals();
    });

    rowsEl.addEventListener('change', function (event) {
        if (event.target.classList.contains('proc-product')) {
            const row = event.target.closest('.proc-item-row');
            const option = event.target.selectedOptions[0];
            const price = option?.dataset.price;

            if (price !== undefined && price !== '') {
                row.querySelector('.proc-price').value = Number(price);
            }

            updateTotals();
        }
    });

    rowsEl.addEventListener('input', function (event) {
        if (event.target.classList.contains('proc-qty') || event.target.classList.contains('proc-price')) {
            updateTotals();
        }
    });

    if (addBtn) {
        addBtn.addEventListener('click', addRow);
    }

    updateTotals();
})();
