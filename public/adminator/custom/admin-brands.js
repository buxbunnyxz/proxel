document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('brandsTable');
    const search = document.getElementById('brandSearch');
    const pageSize = document.getElementById('brandPageSize');
    const count = document.getElementById('visibleBrandCount');
    const empty = document.getElementById('brandSearchEmpty');
    const summary = document.getElementById('brandPageSummary');
    const previous = document.getElementById('brandPrevPage');
    const next = document.getElementById('brandNextPage');
    const pageNumbers = document.getElementById('brandPageNumbers');

    if (!table || !search || !pageSize) {
        return;
    }

    const rows = Array.from(table.querySelectorAll('[data-brand-row]'));
    const sortButtons = Array.from(table.querySelectorAll('[data-brand-sort]'));
    const state = {
        page: 1,
        perPage: 10,
        sortKey: 'name',
        sortDirection: 'asc',
    };

    function sortValue(row, key) {
        return row.dataset['sort' + key.charAt(0).toUpperCase() + key.slice(1)] || '';
    }

    function compareRows(first, second) {
        const firstValue = sortValue(first, state.sortKey);
        const secondValue = sortValue(second, state.sortKey);
        const firstNumber = Number(firstValue);
        const secondNumber = Number(secondValue);
        let result;

        if (!Number.isNaN(firstNumber) && !Number.isNaN(secondNumber)) {
            result = firstNumber - secondNumber;
        } else {
            result = firstValue.localeCompare(secondValue, undefined, {
                numeric: true,
                sensitivity: 'base',
            });
        }

        return state.sortDirection === 'asc' ? result : -result;
    }

    function renderPageNumbers(totalPages) {
        pageNumbers.innerHTML = '';

        if (totalPages <= 1) {
            return;
        }

        const pages = Array.from(new Set([1, state.page - 1, state.page, state.page + 1, totalPages]))
            .filter(function (page) {
                return page >= 1 && page <= totalPages;
            })
            .sort(function (first, second) {
                return first - second;
            });

        pages.forEach(function (page, index) {
            if (index > 0 && page - pages[index - 1] > 1) {
                const spacer = document.createElement('span');
                spacer.className = 'users-datatable-summary';
                spacer.textContent = '...';
                pageNumbers.appendChild(spacer);
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'users-page-button' + (page === state.page ? ' is-active' : '');
            button.textContent = page;
            button.addEventListener('click', function () {
                state.page = page;
                renderTable();
            });
            pageNumbers.appendChild(button);
        });
    }

    function renderTable() {
        const query = search.value.trim().toLowerCase();
        const filteredRows = rows
            .filter(function (row) {
                return row.dataset.search.includes(query);
            })
            .sort(compareRows);

        const total = filteredRows.length;
        const totalPages = state.perPage === 'all' ? 1 : Math.max(1, Math.ceil(total / state.perPage));
        state.page = Math.min(state.page, totalPages);

        const start = state.perPage === 'all' ? 0 : (state.page - 1) * state.perPage;
        const end = state.perPage === 'all' ? total : start + state.perPage;

        rows.forEach(function (row) {
            row.classList.add('is-hidden');
        });

        filteredRows.slice(start, end).forEach(function (row) {
            row.classList.remove('is-hidden');
            table.tBodies[0].appendChild(row);
        });

        count.textContent = total;
        empty.classList.toggle('is-hidden', total !== 0);
        summary.textContent = total === 0
            ? 'Showing 0 brands'
            : 'Showing ' + (start + 1) + ' to ' + Math.min(end, total) + ' of ' + total + ' brands';

        previous.disabled = state.page <= 1;
        next.disabled = state.page >= totalPages;
        renderPageNumbers(totalPages);
    }

    search.addEventListener('input', function () {
        state.page = 1;
        renderTable();
    });

    pageSize.addEventListener('change', function () {
        state.perPage = pageSize.value === 'all' ? 'all' : Number(pageSize.value);
        state.page = 1;
        renderTable();
    });

    previous.addEventListener('click', function () {
        state.page -= 1;
        renderTable();
    });

    next.addEventListener('click', function () {
        state.page += 1;
        renderTable();
    });

    sortButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const key = button.dataset.brandSort;

            if (state.sortKey === key) {
                state.sortDirection = state.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                state.sortKey = key;
                state.sortDirection = 'asc';
            }

            sortButtons.forEach(function (otherButton) {
                otherButton.classList.remove('is-asc', 'is-desc');
                otherButton.querySelector('.sort-indicator').textContent = '↕';
            });

            button.classList.add(state.sortDirection === 'asc' ? 'is-asc' : 'is-desc');
            button.querySelector('.sort-indicator').textContent = state.sortDirection === 'asc' ? '↑' : '↓';
            state.page = 1;
            renderTable();
        });
    });

    renderTable();

    document.querySelectorAll('.brand-toggle-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const button = form.querySelector('.zipcode-status-toggle');
            const statusInput = form.querySelector('input[name="status"]');
            const row = form.closest('[data-brand-row]');

            if (button.disabled) {
                return;
            }

            button.disabled = true;

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                },
                body: new FormData(form),
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    return response.json();
                })
                .then(function (data) {
                    const isOn = Boolean(data.status);

                    button.classList.toggle('is-on', isOn);
                    button.classList.toggle('is-off', !isOn);
                    button.textContent = isOn ? 'On' : 'Off';
                    statusInput.value = isOn ? '0' : '1';

                    if (row) {
                        row.dataset.sortStatus = isOn ? '1' : '0';
                        row.dataset.search = row.dataset.search.replace(/\b(on|off)\b/, isOn ? 'on' : 'off');
                    }
                })
                .catch(function () {
                    alert('Could not update the brand status. Please try again.');
                })
                .finally(function () {
                    button.disabled = false;
                });
        });
    });

    function deleteBrandRow(form) {
        const row = form.closest('[data-brand-row]');
        const submitButton = form.querySelector('button[type="submit"]');

        if (submitButton) {
            submitButton.disabled = true;
        }

        fetch(form.action, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Request failed');
                }

                return response.json();
            })
            .then(function () {
                if (row) {
                    const index = rows.indexOf(row);

                    if (index !== -1) {
                        rows.splice(index, 1);
                    }

                    row.remove();
                }

                renderTable();
            })
            .catch(function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Could not delete',
                        text: 'Please try again.',
                        icon: 'error',
                    });
                } else {
                    alert('Could not delete the brand. Please try again.');
                }

                if (submitButton) {
                    submitButton.disabled = false;
                }
            });
    }

    document.querySelectorAll('[data-confirm-delete]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                if (window.confirm(form.dataset.confirmDelete)) {
                    deleteBrandRow(form);
                }

                return;
            }

            Swal.fire({
                title: 'Delete this brand?',
                text: form.dataset.confirmDelete,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc2626',
                reverseButtons: true,
            }).then(function (result) {
                if (result.isConfirmed) {
                    deleteBrandRow(form);
                }
            });
        });
    });
});
