document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('usersTable');
    const search = document.getElementById('userSearch');
    const pageSize = document.getElementById('userPageSize');
    const count = document.getElementById('visibleUserCount');
    const empty = document.getElementById('userSearchEmpty');
    const summary = document.getElementById('userPageSummary');
    const previous = document.getElementById('userPrevPage');
    const next = document.getElementById('userNextPage');
    const pageNumbers = document.getElementById('userPageNumbers');

    if (!table || !search || !pageSize) {
        return;
    }

    const rows = Array.from(table.querySelectorAll('[data-user-row]'));
    const sortButtons = Array.from(table.querySelectorAll('[data-user-sort]'));
    const state = {
        page: 1,
        perPage: 10,
        sortKey: 'created',
        sortDirection: 'desc',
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
            ? 'Showing 0 users'
            : 'Showing ' + (start + 1) + ' to ' + Math.min(end, total) + ' of ' + total + ' users';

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
            const key = button.dataset.userSort;

            if (state.sortKey === key) {
                state.sortDirection = state.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                state.sortKey = key;
                state.sortDirection = 'asc';
            }

            sortButtons.forEach(function (otherButton) {
                otherButton.classList.remove('is-asc', 'is-desc');
                otherButton.querySelector('.sort-indicator').textContent = '\u2195';
            });

            button.classList.add(state.sortDirection === 'asc' ? 'is-asc' : 'is-desc');
            button.querySelector('.sort-indicator').textContent = state.sortDirection === 'asc' ? '\u2191' : '\u2193';
            state.page = 1;
            renderTable();
        });
    });

    renderTable();
});
