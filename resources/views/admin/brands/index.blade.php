@extends('layouts.admin')

@section('title', 'Proxel - Brands')
@section('admin-active', 'brands')
@section('admin-heading', 'Brands')
@section('admin-crumbs', 'Workspace | Brands')

@section('content')
    <section class="card user-card">
        <div class="card-head users-head">
            <div class="card-title-wrap">
                <h2 class="card-title">Total brands : {{ $brands->count() }}</h2>
            </div>
            <a class="user-button" href="{{ route('admin.brands.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Create brand
            </a>
        </div>

        @if (session('success'))
            <div class="user-notice">{{ session('success') }}</div>
        @endif

        @if ($brands->isEmpty())
            <div class="user-empty">No brands found.</div>
        @else
            <div class="users-toolbar">
                <label class="users-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <span class="sr-only">Search brands</span>
                    <input type="search" id="brandSearch" placeholder="Search brands..." autocomplete="off">
                </label>

                <div class="users-count">
                    <span id="visibleBrandCount">{{ $brands->count() }}</span> of {{ $brands->count() }} brands
                </div>

                <label class="users-page-size">
                    Show
                    <select id="brandPageSize">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">All</option>
                    </select>
                </label>
            </div>

            <div class="users-table-wrap">
                <table class="users-table data-table" id="brandsTable">
                    <thead>
                        <tr>
                            <th>
                                <button type="button" class="user-sort-button is-asc" data-brand-sort="name">
                                    Brand name <span class="sort-indicator">&#8593;</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="user-sort-button" data-brand-sort="type">
                                    Type <span class="sort-indicator">&#8597;</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="user-sort-button" data-brand-sort="status">
                                    Status <span class="sort-indicator">&#8597;</span>
                                </button>
                            </th>
                            <th class="users-actions-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($brands as $brand)
                            <tr data-brand-row
                                data-search="{{ Str::lower($brand->name . ' ' . $brand->type . ' ' . ($brand->status ? 'on' : 'off')) }}"
                                data-sort-name="{{ Str::lower($brand->name) }}"
                                data-sort-type="{{ Str::lower($brand->type) }}"
                                data-sort-status="{{ $brand->status ? 1 : 0 }}">
                                <td data-label="Brand name"><strong>{{ $brand->name }}</strong></td>
                                <td data-label="Type">
                                    <span
                                        class="brand-type-badge {{ $brand->type === 'commercial' ? 'is-commercial' : 'is-residential' }}">
                                        {{ ucfirst($brand->type) }}
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <form method="POST" action="{{ route('admin.brands.update', $brand) }}"
                                        class="brand-toggle-form">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="name" value="{{ $brand->name }}">
                                        <input type="hidden" name="type" value="{{ $brand->type }}">
                                        <input type="hidden" name="status" value="{{ $brand->status ? 0 : 1 }}">
                                        <button type="submit"
                                            class="zipcode-status-toggle {{ $brand->status ? 'is-on' : 'is-off' }}">
                                            {{ $brand->status ? 'On' : 'Off' }}
                                        </button>
                                    </form>
                                </td>
                                <td data-label="Actions" class="users-actions-column">
                                    <div class="user-actions">
                                        <a class="user-icon-button is-edit" href="{{ route('admin.brands.edit', $brand) }}"
                                            title="Edit brand" aria-label="Edit brand">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}"
                                            class="delete-brand-form" data-confirm-delete="This cannot be undone.">
                                            @csrf
                                            @method('DELETE')

                                            <button class="user-icon-button is-delete" type="submit" title="Delete brand"
                                                aria-label="Delete brand">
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

            <div class="user-empty is-hidden" id="brandSearchEmpty">
                No brands match your search.
            </div>

            <div class="users-datatable-footer">
                <div class="users-datatable-summary" id="brandPageSummary"></div>
                <div class="users-datatable-pages">
                    <button type="button" class="users-page-button" id="brandPrevPage">Previous</button>
                    <div class="users-page-numbers" id="brandPageNumbers"></div>
                    <button type="button" class="users-page-button" id="brandNextPage">Next</button>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('styles')
    <style>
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

        .brand-type-badge {
            border-radius: 999px;
            display: inline-flex;
            font-size: 11px;
            font-weight: 800;
            line-height: 1;
            padding: 7px 9px;
            white-space: nowrap;
        }

        .brand-type-badge.is-residential {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .brand-type-badge.is-commercial {
            background: var(--purple-soft);
            color: var(--purple);
        }
    </style>
@endpush

@push('scripts')
    <script defer src="{{ asset('adminator/custom/admin-brands.js') }}"></script>
@endpush
