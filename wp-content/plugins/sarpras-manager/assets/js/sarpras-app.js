document.addEventListener('DOMContentLoaded', function () {
    // 1. Live Table Search & Condition Filter
    function applyTableFilters(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const searchInput = document.querySelector(`.sp-search-input[data-target-table="${tableId}"]`);
        const filterSelect = document.querySelector(`.sp-select[data-filter-table="${tableId}"]`);
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const cond = filterSelect ? filterSelect.value.toLowerCase().trim() : '';
        const colIdx = filterSelect ? parseInt(filterSelect.dataset.filterCol, 10) : -1;

        const rows = table.querySelectorAll('tbody tr');
        rows.forEach((row) => {
            const text = row.textContent.toLowerCase();
            const matchSearch = !query || text.includes(query);
            let matchCond = true;
            if (cond && colIdx >= 0 && row.cells[colIdx]) {
                matchCond = row.cells[colIdx].textContent.toLowerCase().trim() === cond;
            }
            row.style.display = matchSearch && matchCond ? '' : 'none';
        });
    }

    document.querySelectorAll('.sp-search-input[data-target-table]').forEach((el) => {
        el.addEventListener('input', () => applyTableFilters(el.dataset.targetTable));
    });

    document.querySelectorAll('.sp-select[data-filter-table]').forEach((el) => {
        el.addEventListener('change', () => applyTableFilters(el.dataset.filterTable));
    });

    // 2. Shared AJAX Form Handler
    function bindAjaxForm(formId, actionName, alertId) {
        const form = document.getElementById(formId);
        const alertBox = document.getElementById(alertId);
        if (!form || !alertBox || typeof sarprasAjax === 'undefined') return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const origText = btn ? btn.textContent : '';
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengirim...';
            }

            const data = new FormData(form);
            data.append('action', actionName);
            data.append('nonce', sarprasAjax.nonce);

            fetch(sarprasAjax.url, { method: 'POST', body: data })
                .then((res) => res.json())
                .then((res) => {
                    alertBox.style.display = 'block';
                    alertBox.className = 'sp-alert ' + (res.success ? 'sp-alert-success' : 'sp-alert-error');
                    alertBox.textContent = res.data && res.data.message ? res.data.message : 'Terjadi kesalahan.';
                    if (res.success) {
                        form.reset();
                    }
                })
                .catch(() => {
                    alertBox.style.display = 'block';
                    alertBox.className = 'sp-alert sp-alert-error';
                    alertBox.textContent = 'Koneksi gagal. Silakan coba lagi.';
                })
                .finally(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = origText;
                    }
                });
        });
    }

    bindAjaxForm('sp-form-peminjaman', 'sarpras_submit_peminjaman', 'sp-pinjam-alert');
    bindAjaxForm('sp-form-kerusakan', 'sarpras_submit_kerusakan', 'sp-rusak-alert');

    // 3. FAQ Accordion
    document.querySelectorAll('.sp-faq-q').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.sp-faq-item');
            if (item) item.classList.toggle('open');
        });
    });
});
