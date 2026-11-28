@extends('layouts.admin')

@section('title', 'Proxel - Zip Codes')
@section('admin-active', 'zipcodes')
@section('admin-heading', 'Zip Codes')
@section('admin-crumbs', 'Workspace | Zip Codes')

@section('content')
    <section class="card user-card">
        <div class="card-head users-head">
            <div class="card-title-wrap">
                {{-- <span class="eyebrow">Admin</span> --}}
                <h2 class="card-title">Total zip codes : {{ $zipcodes->count() }}</h2>
            </div>
            <a class="user-button" href="{{ route('admin.zipcodes.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Create zip code
            </a>
        </div>

        @if (session('success'))
            <div class="user-notice">{{ session('success') }}</div>
        @endif

        @if ($zipcodes->isEmpty())
            <div class="user-empty">No zip codes found.</div>
        @else
            <div class="users-toolbar">
                <label class="users-select-all">
                    <input type="checkbox" id="zipcodeSelectAll" aria-label="Select all zip codes">
                    Select all
                </label>

                <label class="users-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <span class="sr-only">Search zip codes</span>
                    <input type="search" id="zipcodeSearch" placeholder="Search zip codes..." autocomplete="off">
                </label>

                <div class="users-count">
                    <span id="visibleZipcodeCount">{{ $zipcodes->count() }}</span> of {{ $zipcodes->count() }} zip
                    codes
                </div>
            </div>

            <div class="zipcode-bulk-bar is-hidden" id="zipcodeBulkBar">
                <span id="zipcodeSelectedCount">0 selected</span>
                <div class="zipcode-bulk-actions">
                    <button type="button" class="zipcode-bulk-button is-on" id="zipcodeBulkOn">Turn On</button>
                    <button type="button" class="zipcode-bulk-button is-off" id="zipcodeBulkOff">Turn Off</button>
                </div>
            </div>

            <div class="users-table-wrap">
                <table class="users-table data-table" id="zipcodesTable"
                    data-bulk-status-url="{{ route('admin.zipcodes.bulk-status') }}">
                    <thead>
                        <tr>
                            <th class="zipcode-checkbox-col"></th>
                            <th>
                                <button type="button" class="user-sort-button is-asc" data-zipcode-sort="zip">
                                    Zip code <span class="sort-indicator">&#8593;</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="user-sort-button" data-zipcode-sort="status">
                                    Status <span class="sort-indicator">&#8597;</span>
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($zipcodes as $zipcode)
                            <tr data-zipcode-row
                                data-search="{{ Str::lower($zipcode->zip . ' ' . ($zipcode->status ? 'on' : 'off')) }}"
                                data-sort-zip="{{ Str::lower($zipcode->zip) }}"
                                data-sort-status="{{ $zipcode->status ? 1 : 0 }}">
                                <td class="zipcode-checkbox-col" data-label="">
                                    <input type="checkbox" class="zipcode-row-checkbox" data-zipcode-checkbox
                                        value="{{ $zipcode->id }}" aria-label="Select zip code {{ $zipcode->zip }}">
                                </td>
                                <td data-label="Zip code"><strong>{{ $zipcode->zip }}</strong></td>
                                <td data-label="Status">
                                    <form method="POST" action="{{ route('admin.zipcodes.update', $zipcode) }}"
                                        class="zipcode-toggle-form">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="zip" value="{{ $zipcode->zip }}">
                                        <input type="hidden" name="status" value="{{ $zipcode->status ? 0 : 1 }}">
                                        <button type="submit"
                                            class="zipcode-status-toggle {{ $zipcode->status ? 'is-on' : 'is-off' }}">
                                            {{ $zipcode->status ? 'On' : 'Off' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="user-empty is-hidden" id="zipcodeSearchEmpty">
                No zip codes match your search.
            </div>

            <div class="users-datatable-footer">
                <div class="users-datatable-summary" id="zipcodePageSummary"></div>
                <div class="users-datatable-pages">
                    <button type="button" class="users-page-button" id="zipcodePrevPage">Previous</button>
                    <div class="users-page-numbers" id="zipcodePageNumbers"></div>
                    <button type="button" class="users-page-button" id="zipcodeNextPage">Next</button>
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

        .zipcode-checkbox-col {
            width: 40px;
        }

        .users-select-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--t-muted);
            cursor: pointer;
            white-space: nowrap;
        }

        .users-select-all input {
            width: 16px;
            height: 16px;
        }

        .zipcode-bulk-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 0 24px 16px;
            padding: 10px 16px;
            background: color-mix(in oklab, var(--primary, #2563eb) 8%, transparent);
            border: 1px solid color-mix(in oklab, var(--primary, #2563eb) 24%, transparent);
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .zipcode-bulk-actions {
            display: flex;
            gap: 8px;
        }

        .zipcode-bulk-button {
            border: 1px solid transparent;
            border-radius: 999px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            padding: 6px 16px;
            transition: background-color 160ms ease, color 160ms ease, border-color 160ms ease;
        }

        .zipcode-bulk-button.is-on {
            background: color-mix(in oklab, #16a34a 14%, transparent);
            border-color: color-mix(in oklab, #16a34a 30%, transparent);
            color: #15803d;
        }

        .zipcode-bulk-button.is-off {
            background: color-mix(in oklab, #dc2626 10%, transparent);
            border-color: color-mix(in oklab, #dc2626 26%, transparent);
            color: #dc2626;
        }

        .zipcode-bulk-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        @media (max-width: 760px) {
            .zipcode-checkbox-col {
                width: auto;
            }

            .users-table td.zipcode-checkbox-col {
                grid-template-columns: minmax(0, 1fr);
            }

            .zipcode-bulk-bar {
                margin: 0 18px 16px;
                flex-direction: column;
                align-items: stretch;
            }

            .zipcode-bulk-actions {
                justify-content: stretch;
            }

            .zipcode-bulk-button {
                flex: 1;
            }
        }
    </style>
@endpush

@push('scripts')
    <script defer src="{{ asset('adminator/custom/admin-zipcodes.js') }}"></script>
@endpush
