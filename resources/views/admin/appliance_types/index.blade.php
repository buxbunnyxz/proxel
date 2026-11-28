@extends('layouts.admin')

@section('title', 'Proxel - Appliance Types')
@section('admin-active', 'appliance_types')
@section('admin-heading', 'Appliance Types')
@section('admin-crumbs', 'Workspace | Appliance types')

@section('content')
    <section class="card user-card">
        <div class="card-head users-head">
            <div class="card-title-wrap">
                <h2 class="card-title">Total appliance types : {{ $types->count() }}</h2>
            </div>
            <a class="user-button" href="{{ route('admin.appliance_types.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Create appliance type
            </a>
        </div>

        @if (session('success'))
            <div class="user-notice">{{ session('success') }}</div>
        @endif

        @if ($types->isEmpty())
            <div class="user-empty">No appliance types found. The service request form will only offer "Other".</div>
        @else
            <form method="POST" action="{{ route('admin.appliance_types.bulk_destroy') }}" id="bulkDeleteForm">
                @csrf
            </form>

            <div class="bulk-bar" id="bulkBar">
                <span><strong id="bulkCount">0</strong> selected</span>
                <button type="button" class="user-button is-danger" id="bulkDeleteBtn">
                    <i class="bi bi-trash3-fill"></i> Delete selected
                </button>
            </div>

            <div class="users-table-wrap">
                <table class="users-table data-table">
                    <thead>
                        <tr>
                            <th class="bulk-check-col">
                                <input type="checkbox" id="selectAllTypes" aria-label="Select all appliance types">
                            </th>
                            <th>French name</th>
                            <th>English name</th>
                            <th>Status</th>
                            <th class="users-actions-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($types as $type)
                            <tr>
                                <td class="bulk-check-col" data-label="Select">
                                    <input type="checkbox" class="type-check" name="ids[]" value="{{ $type->id }}"
                                        form="bulkDeleteForm" aria-label="Select {{ $type->name_en }}">
                                </td>
                                <td data-label="French name"><strong>{{ $type->name_fr }}</strong></td>
                                <td data-label="English name">{{ $type->name_en }}</td>
                                <td data-label="Status">
                                    <form method="POST" action="{{ route('admin.appliance_types.update', $type) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name_fr" value="{{ $type->name_fr }}">
                                        <input type="hidden" name="name_en" value="{{ $type->name_en }}">
                                        <input type="hidden" name="status" value="{{ $type->status ? 0 : 1 }}">
                                        <button type="submit"
                                            class="zipcode-status-toggle {{ $type->status ? 'is-on' : 'is-off' }}">
                                            {{ $type->status ? 'On' : 'Off' }}
                                        </button>
                                    </form>
                                </td>
                                <td data-label="Actions" class="users-actions-column">
                                    <div class="user-actions">
                                        <a class="user-icon-button is-edit"
                                            href="{{ route('admin.appliance_types.edit', $type) }}"
                                            title="Edit appliance type" aria-label="Edit appliance type">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.appliance_types.destroy', $type) }}"
                                            class="delete-type-form"
                                            data-confirm-message="{{ $type->name_en }}: this cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="user-icon-button is-delete" type="submit"
                                                title="Delete appliance type" aria-label="Delete appliance type">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('styles')
    <style>
        .bulk-check-col {
            text-align: center;
            width: 44px;
        }

        .bulk-check-col input {
            cursor: pointer;
            height: 17px;
            width: 17px;
        }

        .bulk-bar {
            align-items: center;
            background: color-mix(in oklab, #dc2626 8%, transparent);
            border: 1px solid color-mix(in oklab, #dc2626 22%, transparent);
            border-radius: 10px;
            display: none;
            gap: 14px;
            justify-content: space-between;
            margin: 0 0 14px;
            padding: 10px 14px;
        }

        .bulk-bar.is-visible {
            display: flex;
        }

        .user-button.is-danger {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }

        .zipcode-status-toggle {
            border: 1px solid transparent;
            border-radius: 999px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 14px;
            transition: background-color 160ms ease, color 160ms ease, border-color 160ms ease;
        }

        .zipcode-status-toggle.is-on {
            background: color-mix(in oklab, #16a34a 14%, transparent);
            border-color: color-mix(in oklab, #16a34a 30%, transparent);
            color: #15803d;
        }

        .zipcode-status-toggle.is-off {
            background: color-mix(in oklab, #dc2626 10%, transparent);
            border-color: color-mix(in oklab, #dc2626 26%, transparent);
            color: #dc2626;
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function() {
            const selectAll = document.getElementById('selectAllTypes');
            const checks = Array.from(document.querySelectorAll('.type-check'));
            const bar = document.getElementById('bulkBar');
            const count = document.getElementById('bulkCount');
            const bulkForm = document.getElementById('bulkDeleteForm');
            const bulkBtn = document.getElementById('bulkDeleteBtn');
            if (!selectAll || !bulkForm) return;

            function refresh() {
                const selected = checks.filter(c => c.checked).length;
                count.textContent = selected;
                bar.classList.toggle('is-visible', selected > 0);
                selectAll.checked = selected > 0 && selected === checks.length;
                selectAll.indeterminate = selected > 0 && selected < checks.length;
            }

            selectAll.addEventListener('change', function() {
                checks.forEach(c => c.checked = selectAll.checked);
                refresh();
            });
            checks.forEach(c => c.addEventListener('change', refresh));

            bulkBtn.addEventListener('click', function() {
                const selected = checks.filter(c => c.checked).length;
                if (!selected) return;
                const text = 'Delete ' + selected + ' appliance type' + (selected === 1 ? '' : 's') +
                    '? This cannot be undone.';

                if (typeof Swal === 'undefined') {
                    if (window.confirm(text)) bulkForm.submit();
                    return;
                }

                Swal.fire({
                    title: 'Delete selected?',
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#dc2626',
                    reverseButtons: true,
                }).then(function(result) {
                    if (result.isConfirmed) bulkForm.submit();
                });
            });

            refresh();
        })();

        document.querySelectorAll('.delete-type-form').forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                if (typeof Swal === 'undefined') {
                    if (window.confirm(form.dataset.confirmMessage)) form.submit();
                    return;
                }

                Swal.fire({
                    title: 'Delete this appliance type?',
                    text: form.dataset.confirmMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#dc2626',
                    reverseButtons: true,
                }).then(function(result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
@endpush
