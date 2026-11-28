document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('zipcodesTable');
    const search = document.getElementById('zipcodeSearch');
    const count = document.getElementById('visibleZipcodeCount');
    const empty = document.getElementById('zipcodeSearchEmpty');
    const summary = document.getElementById('zipcodePageSummary');
    const previous = document.getElementById('zipcodePrevPage');
    const next = document.getElementById('zipcodeNextPage');
    const pageNumbers = document.getElementById('zipcodePageNumbers');

    if (!table || !search) {
        return;
    }

    const rows = Array.from(table.querySelectorAll('[data-zipcode-row]'));
    const sortButtons = Array.from(table.querySelectorAll('[data-zipcode-sort]'));
    const selectAll = document.getElementById('zipcodeSelectAll');
    const bulkBar = document.getElementById('zipcodeBulkBar');
    const bulkCount = document.getElementById('zipcodeSelectedCount');
    const bulkOnButton = document.getElementById('zipcodeBulkOn');
    const bulkOffButton = document.getElementById('zipcodeBulkOff');
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    const bulkStatusUrl = table.dataset.bulkStatusUrl;
    const state = {
        page: 1,
        perPage: 10,
        sortKey: 'zip',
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
            ? 'Showing 0 zip codes'
            : 'Showing ' + (start + 1) + ' to ' + Math.min(end, total) + ' of ' + total + ' zip codes';

        previous.disabled = state.page <= 1;
        next.disabled = state.page >= totalPages;
        renderPageNumbers(totalPages);
        updateSelectAllState();
    }

    function visibleCheckboxes() {
        return rows
            .filter(function (row) {
                return !row.classList.contains('is-hidden');
            })
            .map(function (row) {
                return row.querySelector('[data-zipcode-checkbox]');
            })
            .filter(Boolean);
    }

    function updateSelectAllState() {
        if (!selectAll) {
            return;
        }

        const checkboxes = visibleCheckboxes();
        const checkedCount = checkboxes.filter(function (checkbox) {
            return checkbox.checked;
        }).length;

        selectAll.disabled = checkboxes.length === 0;
        selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
        selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;

        updateBulkBar();
    }

    function checkedCheckboxes() {
        return rows
            .map(function (row) {
                return row.querySelector('[data-zipcode-checkbox]');
            })
            .filter(function (checkbox) {
                return checkbox && checkbox.checked;
            });
    }

    function updateBulkBar() {
        if (!bulkBar) {
            return;
        }

        const checked = checkedCheckboxes();

        bulkBar.classList.toggle('is-hidden', checked.length === 0);
        bulkCount.textContent = checked.length + ' selected';
    }

    function setBulkStatus(status) {
        const checkboxes = checkedCheckboxes();

        if (!bulkStatusUrl || checkboxes.length === 0) {
            return;
        }

        const ids = checkboxes.map(function (checkbox) {
            return checkbox.value;
        });

        bulkOnButton.disabled = true;
        bulkOffButton.disabled = true;

        fetch(bulkStatusUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken ? csrfToken.content : '',
            },
            body: JSON.stringify({ ids: ids, status: status }),
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Request failed');
                }

                return response.json();
            })
            .then(function (data) {
                const isOn = Boolean(data.status);

                checkboxes.forEach(function (checkbox) {
                    const row = checkbox.closest('[data-zipcode-row]');

                    if (!row) {
                        return;
                    }

                    const button = row.querySelector('.zipcode-status-toggle');
                    const statusInput = row.querySelector('.zipcode-toggle-form input[name="status"]');

                    if (button) {
                        button.classList.toggle('is-on', isOn);
                        button.classList.toggle('is-off', !isOn);
                        button.textContent = isOn ? 'On' : 'Off';
                    }

                    if (statusInput) {
                        statusInput.value = isOn ? '0' : '1';
                    }

                    row.dataset.sortStatus = isOn ? '1' : '0';
                    row.dataset.search = row.dataset.search.replace(/\b(on|off)\b/, isOn ? 'on' : 'off');
                });
            })
            .catch(function () {
                alert('Could not update the selected zip codes. Please try again.');
            })
            .finally(function () {
                bulkOnButton.disabled = false;
                bulkOffButton.disabled = false;
            });
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            visibleCheckboxes().forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });
            updateSelectAllState();
        });

        table.addEventListener('change', function (event) {
            if (event.target.matches('[data-zipcode-checkbox]')) {
                updateSelectAllState();
            }
        });
    }

    if (bulkOnButton && bulkOffButton) {
        bulkOnButton.addEventListener('click', function () {
            setBulkStatus(true);
        });

        bulkOffButton.addEventListener('click', function () {
            setBulkStatus(false);
        });
    }

    search.addEventListener('input', function () {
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
            const key = button.dataset.zipcodeSort;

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

    document.querySelectorAll('.zipcode-toggle-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const button = form.querySelector('.zipcode-status-toggle');
            const statusInput = form.querySelector('input[name="status"]');
            const row = form.closest('[data-zipcode-row]');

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
                    alert('Could not update the zip code status. Please try again.');
                })
                .finally(function () {
                    button.disabled = false;
                });
        });
    });
});
