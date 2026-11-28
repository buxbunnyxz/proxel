@extends('layouts.admin')

@section('title', 'Proxel - Service Requests')
@section('admin-active', 'service-requests')
@section('admin-heading', 'Service Requests')
@section('admin-crumbs', 'Workspace | Service Requests')

@section('content')
    @php
        $hasAdvancedFilter = filled($date ?? null) || filled($dispatch ?? null) || filled($payment ?? null) || filled($from ?? null) || filled($to ?? null);
    @endphp

    <section class="card requests-card">
        <div class="card-head requests-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Admin</span>
                <h2 class="card-title">Service requests</h2>
            </div>

            <div class="request-filters" aria-label="Request filters">
                <a class="filter-chip {{ empty($kind) && !$hasAdvancedFilter ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests') }}">
                    All
                </a>
                <a class="filter-chip {{ $kind === 'residential' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['kind' => 'residential']) }}">
                    Residential
                </a>
                <a class="filter-chip {{ $kind === 'commercial' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['kind' => 'commercial']) }}">
                    Commercial
                </a>
                <a class="filter-chip {{ ($date ?? null) === 'today' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['date' => 'today']) }}">
                    Today
                </a>
                <a class="filter-chip {{ ($dispatch ?? null) === 'assigned' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['dispatch' => 'assigned']) }}">
                    Dispatched
                </a>
                <a class="filter-chip {{ ($dispatch ?? null) === 'unassigned' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['dispatch' => 'unassigned']) }}">
                    Unassigned
                </a>
                <a class="filter-chip {{ ($payment ?? null) === 'paid' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['payment' => 'paid']) }}">
                    Paid
                </a>
                <a class="filter-chip {{ ($payment ?? null) === 'unpaid' ? 'is-active' : '' }}"
                    href="{{ route('admin.service_requests', ['payment' => 'unpaid']) }}">
                    Unpaid
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.service_requests') }}" class="date-filter-form">
            @foreach (['kind' => $kind ?? null, 'dispatch' => $dispatch ?? null, 'payment' => $payment ?? null, 'date' => $date ?? null] as $name => $value)
                @if (filled($value))
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endif
            @endforeach

            <label class="date-filter-field">
                <span>From</span>
                <input type="date" name="from" value="{{ $from ?? '' }}">
            </label>
            <label class="date-filter-field">
                <span>To</span>
                <input type="date" name="to" value="{{ $to ?? '' }}">
            </label>
            <button type="submit" class="date-filter-btn">
                <i class="bi bi-funnel-fill"></i> Filter
            </button>
            @if (filled($from ?? null) || filled($to ?? null))
                <a class="date-filter-btn is-clear" href="{{ route('admin.service_requests', array_filter(['kind' => $kind ?? null, 'dispatch' => $dispatch ?? null, 'payment' => $payment ?? null, 'date' => $date ?? null])) }}"><i class="bi bi-x-circle-fill"></i> Clear dates</a>
            @endif
        </form>

        <div class="requests-toolbar">
            <label class="request-search">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" id="requestSearch" placeholder="Search requests..." autocomplete="off">
            </label>

            <div class="request-count">
                <span id="visibleRequestCount">{{ $requests->count() }}</span> of {{ $requests->count() }} requests
            </div>

            <label class="request-page-size">
                Show
                <select id="requestPageSize">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="all">All</option>
                </select>
            </label>
        </div>

        @if ($requests->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M7 10h10M7 14h7" />
                    </svg>
                </div>
                <strong>No service requests yet</strong>
                <span>New requests will appear here automatically.</span>
            </div>
        @else
            <div class="requests-table-wrap">
                <table class="requests-table data-table" id="requestsTable">
                    <thead>
                        <tr>
                            <th>
                                <button type="button" class="sort-button" data-sort="request">
                                    Request <span class="sort">↕</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="sort-button" data-sort="customer">
                                    Customer <span class="sort">↕</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="sort-button" data-sort="appliance">
                                    Appliance <span class="sort">↕</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="sort-button" data-sort="location">
                                    Location <span class="sort">↕</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="sort-button" data-sort="dispatch">
                                    Dispatch <span class="sort">↕</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="sort-button" data-sort="payment">
                                    Payment <span class="sort">↕</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="sort-button is-desc" data-sort="sent">
                                    Sent <span class="sort">↓</span>
                                </button>
                            </th>
                            <th class="actions-col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($requests as $request)
                            @php
                                $paymentState = (string) $request->payment_state;
                                $payment = $paymentState === '1' ? 'Paid' : 'Unpaid';
                                $dispatchUser = $dispatchUsers->get((int) $request->dispatch);
                                $dispatch = $dispatchUser?->name ?? 'Unassigned';
                                $isDispatched = filled($request->dispatch) && $dispatchUser;
                                $problem = trim((string) $request->problem_desc);
                            @endphp

                            <tr data-request-row @class(['is-dispatched' => $isDispatched, 'is-mobile-collapsed'])
                                data-search="{{ Str::lower(implode(' ', array_filter([$request->formatted_request_id, $request->request_kind, $request->name, $request->email, $request->phone, $request->brand, $request->type, $request->model_number, $request->city, $request->province, $dispatch, $payment, $problem]))) }}"
                                data-sort-request="{{ Str::lower($request->formatted_request_id) }}"
                                data-sort-customer="{{ Str::lower($request->name ?: '') }}"
                                data-sort-appliance="{{ Str::lower(trim(($request->brand ?: '') . ' ' . ($request->type ?: '') . ' ' . ($request->model_number ?: ''))) }}"
                                data-sort-location="{{ Str::lower(trim(($request->city ?: '') . ' ' . ($request->province ?: '') . ' ' . ($request->postal_code ?: ''))) }}"
                                data-sort-dispatch="{{ Str::lower($dispatch) }}"
                                data-sort-payment="{{ Str::lower($payment) }}"
                                data-sort-sent="{{ optional($request->sent_at ?: $request->created_at)->timestamp ?? 0 }}">

                                <td data-label="Request">
                                    <div class="request-cell-head">
                                        <div>
                                            <div class="request-id">{{ $request->formatted_request_id }}</div>
                                            <span
                                                class="type-badge {{ $request->request_kind === 'commercial' ? 'is-commercial' : 'is-residential' }}">
                                                {{ ucfirst($request->request_kind ?? 'residential') }}
                                            </span>
                                        </div>

                                        <button type="button" class="mobile-row-toggle" data-row-toggle
                                            aria-expanded="false">
                                            <span data-row-toggle-label>Display full</span>
                                        </button>
                                    </div>

                                    <div class="mobile-request-summary">
                                        <span>{{ $request->name ?: 'Unknown customer' }}</span>
                                        <span>{{ $dispatch }}</span>
                                    </div>
                                </td>

                                <td data-label="Customer">
                                    <div class="customer-info">
                                        <div class="strong customer-name">{{ $request->name ?: 'Unknown' }}</div>

                                        @if ($request->email)
                                            <a class="muted customer-contact customer-email"
                                                href="mailto:{{ $request->email }}">
                                                {{ $request->email }}
                                            </a>
                                        @else
                                            <div class="muted customer-contact">No email</div>
                                        @endif

                                        @if ($request->phone)
                                            <a class="muted customer-contact customer-phone"
                                                href="tel:{{ preg_replace('/[^0-9+]/', '', $request->phone) }}">
                                                {{ $request->phone }}
                                            </a>
                                        @else
                                            <div class="muted customer-contact">No phone</div>
                                        @endif
                                    </div>
                                </td>

                                <td data-label="Appliance">
                                    <div class="strong">{{ $request->brand ?: 'Unknown brand' }}</div>
                                    <div class="muted">{{ $request->type ?: 'Type not set' }}</div>

                                    @if ($request->model_number)
                                        <div class="muted">Model: {{ $request->model_number }}</div>
                                    @endif
                                </td>

                                <td data-label="Location">
                                    <div class="strong">
                                        {{ collect([$request->city, $request->province])->filter()->join(', ') ?:'Not set' }}
                                    </div>
                                    <div class="muted">{{ $request->postal_code ?: 'No postal code' }}</div>
                                </td>

                                <td data-label="Dispatch">
                                    <span class="status-pill btn btn--soft-info">{{ $dispatch }}</span>
                                </td>

                                <td data-label="Payment">
                                    <span class="status-pill {{ $paymentState === '1' ? 'is-paid' : 'is-unpaid' }}">
                                        {{ $payment }}
                                    </span>
                                </td>

                                <td data-label="Sent">
                                    <div class="strong">
                                        {{ optional($request->sent_at)->format('M j, Y') ?: $request->created_at->format('M j, Y') }}
                                    </div>
                                    <div class="muted">
                                        {{ optional($request->sent_at)->format('g:i A') ?: $request->created_at->format('g:i A') }}
                                    </div>
                                </td>

                                <td data-label="Action" class="actions-col">
                                    <div class="action-buttons">
                                        <a class="table-action"
                                            href="{{ route('admin.service_request.show', $request) }}">
                                            View
                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.service_request.destroy', $request) }}"
                                            class="delete-request-form" data-confirm-delete="This cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-action is-danger"
                                                aria-label="Delete request">
                                                <svg viewBox="0 0 24 24" class="bin-icon" aria-hidden="true">
                                                    <path d="M4 7h16" />
                                                    <path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                                    <path d="M6 7l1 13a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-13" />
                                                    <path d="M10 11v6M14 11v6" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="empty-state is-hidden" id="requestSearchEmpty">
                <strong>No matches</strong>
                <span>Try a different customer, request ID, brand, or location.</span>
            </div>

            <div class="datatable-footer">
                <div class="datatable-summary" id="requestPageSummary"></div>

                <div class="datatable-pages">
                    <button type="button" class="page-btn" id="requestPrevPage">Previous</button>
                    <div class="page-numbers" id="requestPageNumbers"></div>
                    <button type="button" class="page-btn" id="requestNextPage">Next</button>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('styles')
    <style>
        .date-filter-form {
            align-items: flex-end;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin: 0 0 14px;
        }

        .date-filter-field {
            color: var(--t-base);
            display: grid;
            font-size: 12px;
            font-weight: 700;
            gap: 4px;
        }

        .date-filter-field input {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--t-base);
            color-scheme: light;
            font: inherit;
            font-weight: 500;
            height: 42px;
            outline: 0;
            padding: 0 12px;
        }

        [data-theme="dark"] .date-filter-field input {
            color-scheme: dark;
        }

        .date-filter-field input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        .date-filter-btn {
            align-items: center;
            background: var(--primary);
            border: 0;
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            font-size: 13px;
            font-weight: 800;
            gap: 8px;
            height: 42px;
            padding: 0 20px;
            transition: background-color 160ms ease;
        }

        .date-filter-btn:hover {
            background: var(--primary-dark);
        }

        a.date-filter-btn {
            text-decoration: none;
        }

        .date-filter-btn.is-clear {
            background: #475569;
        }

        .date-filter-btn.is-clear:hover {
            background: #334155;
        }

        .requests-card {
            display: block;
        }

        .requests-head,
        .requests-toolbar,
        .request-filters,
        .request-search,
        .request-count,
        .request-page-size,
        .datatable-footer,
        .datatable-pages,
        .page-numbers {
            align-items: center;
            display: flex;
        }

        .requests-head {
            gap: 16px;
        }

        .request-filters {
            flex-wrap: wrap;
            gap: 8px;
        }

        .filter-chip,
        .table-action {
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--t-muted);
            font-size: 12px;
            font-weight: 700;
            padding: 8px 12px;
            text-decoration: none;
            transition: 160ms ease;
        }

        .filter-chip:hover,
        .filter-chip.is-active,
        .table-action:hover {
            background: var(--primary-soft);
            border-color: color-mix(in oklab, var(--primary) 30%, var(--border));
            color: var(--primary);
        }

        .requests-toolbar {
            border-bottom: 1px solid var(--border-soft);
            border-top: 1px solid var(--border-soft);
            gap: 14px;
            justify-content: space-between;
            margin: 18px -24px 0;
            padding: 14px 24px;
        }

        .request-search {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 12px;
            gap: 10px;
            max-width: 420px;
            padding: 0 12px;
            width: 100%;
        }

        .request-search svg {
            color: var(--t-light);
            fill: none;
            height: 17px;
            stroke: currentColor;
            stroke-width: 1.8;
            width: 17px;
        }

        .request-search input {
            background: transparent;
            border: 0;
            color: var(--t-base);
            font: inherit;
            min-width: 0;
            outline: 0;
            padding: 11px 0;
            width: 100%;
        }

        .request-count {
            color: var(--t-muted);
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 700;
        }

        .request-page-size {
            color: var(--t-muted);
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 700;
            gap: 8px;
        }

        .request-page-size select {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--t-base);
            font: inherit;
            outline: 0;
            padding: 8px 28px 8px 10px;
        }

        .requests-table-wrap {
            overflow-x: auto;
            margin: 0 -24px -18px;
        }

        .requests-table {
            border-collapse: collapse;
            min-width: 980px;
            width: 100%;
        }

        .requests-table th,
        .requests-table td {
            border-bottom: 1px solid var(--border-soft);
            padding: 16px 14px;
            text-align: left;
            vertical-align: middle;
        }

        .requests-table tbody tr.is-dispatched {
            background: var(--info-soft);
        }

        .requests-table th {
            color: var(--t-light);
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .sort-button {
            align-items: center;
            background: transparent;
            border: 0;
            color: inherit;
            cursor: pointer;
            display: inline-flex;
            font: inherit;
            gap: 6px;
            letter-spacing: inherit;
            padding: 0;
            text-align: left;
            text-transform: inherit;
        }

        .sort-button:hover,
        .sort-button.is-asc,
        .sort-button.is-desc {
            color: var(--primary);
        }

        .sort {
            font-size: 11px;
            line-height: 1;
        }

        .requests-table tbody tr {
            transition: background 160ms ease;
        }

        .requests-table tbody tr:hover {
            background: var(--bg-hover);
        }

        .request-id,
        .strong {
            color: var(--t-base);
            font-weight: 800;
        }

        .request-id {
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .mobile-request-summary,
        .mobile-row-toggle {
            display: none;
        }

        .muted {
            color: var(--t-muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .customer-info {
            min-width: 0;
            max-width: 100%;
        }

        .customer-name {
            max-width: 100%;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .customer-contact {
            display: block;
            max-width: 100%;
            overflow-wrap: anywhere;
            text-decoration: none;
            white-space: normal;
            word-break: break-word;
        }

        .customer-contact:hover {
            color: var(--primary);
        }

        .type-badge,
        .status-pill {
            border-radius: 999px;
            display: inline-flex;
            font-size: 11px;
            font-weight: 800;
            line-height: 1;
            padding: 7px 9px;
            white-space: nowrap;
        }

        .type-badge.is-residential {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .type-badge.is-commercial {
            background: var(--purple-soft);
            color: var(--purple);
        }

        .status-pill {
            background: var(--bg-muted);
            color: var(--t-muted);
        }

        .status-pill.is-primary {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .status-pill.is-paid {
            background: color-mix(in oklab, #16a34a 12%, transparent);
            color: #15803d;
        }

        .status-pill.is-unpaid {
            background: color-mix(in oklab, #dc2626 12%, transparent);
            color: #dc2626;
        }

        .actions-col {
            text-align: right;
        }

        .action-buttons {
            align-items: center;
            display: inline-flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .delete-request-form {
            display: inline-flex;
        }

        .table-action.is-danger {
            align-items: center;
            background: transparent;
            color: var(--t-muted);
            cursor: pointer;
            display: inline-flex;
            justify-content: center;
            padding: 8px;
        }

        .table-action.is-danger:hover {
            background: color-mix(in oklab, #dc2626 10%, transparent);
            border-color: color-mix(in oklab, #dc2626 26%, transparent);
            color: #dc2626;
        }

        .bin-icon {
            fill: none;
            height: 15px;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8;
            width: 15px;
        }

        .empty-state {
            align-items: center;
            color: var(--t-muted);
            display: flex;
            flex-direction: column;
            gap: 8px;
            justify-content: center;
            min-height: 260px;
            padding: 32px 16px;
            text-align: center;
        }

        .empty-state strong {
            color: var(--t-base);
            font-size: 18px;
        }

        .empty-state.is-hidden,
        [data-request-row].is-hidden {
            display: none;
        }

        .empty-icon {
            background: var(--bg-muted);
            border-radius: 16px;
            color: var(--t-muted);
            display: grid;
            height: 58px;
            place-items: center;
            width: 58px;
        }

        .empty-icon svg {
            fill: none;
            height: 26px;
            stroke: currentColor;
            stroke-width: 1.7;
            width: 26px;
        }

        .datatable-footer {
            border-top: 1px solid var(--border-soft);
            gap: 16px;
            justify-content: space-between;
            margin: 18px -24px -18px;
            padding: 14px 24px 0;
        }

        .datatable-summary {
            color: var(--t-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .datatable-pages,
        .page-numbers {
            gap: 8px;
        }

        .page-btn {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--t-muted);
            cursor: pointer;
            font-size: 12px;
            font-weight: 800;
            padding: 8px 10px;
            transition: 160ms ease;
        }

        .page-btn:hover:not(:disabled),
        .page-btn.is-active {
            background: var(--primary-soft);
            border-color: color-mix(in oklab, var(--primary) 30%, var(--border));
            color: var(--primary);
        }

        .page-btn:disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        @media (max-width: 760px) {

            .requests-head,
            .requests-toolbar,
            .datatable-footer,
            .datatable-pages {
                align-items: stretch;
                flex-direction: column;
            }

            .requests-head {
                gap: 12px;
            }

            .request-filters {
                justify-content: center;
                width: 100%;
            }

            .filter-chip {
                flex: 1 1 auto;
                text-align: center;
            }

            .requests-toolbar {
                margin-left: -18px;
                margin-right: -18px;
                padding-left: 18px;
                padding-right: 18px;
            }

            .request-search {
                max-width: none;
            }

            .request-count {
                justify-content: flex-start;
            }

            .request-page-size {
                justify-content: space-between;
            }

            .requests-table-wrap {
                margin: 0;
                overflow: visible;
            }

            .requests-table,
            .requests-table tbody,
            .requests-table tr,
            .requests-table td {
                display: block;
                min-width: 0;
                width: 100%;
            }

            .requests-table {
                border-collapse: separate;
            }

            .requests-table thead {
                display: none;
            }

            .requests-table tr {
                background: var(--bg-card);
                border: 1px solid var(--border-soft);
                border-radius: 16px;
                box-shadow: var(--shadow-sm);
                margin-top: 14px;
                overflow: hidden;
            }

            .requests-table td {
                align-items: flex-start;
                border-bottom: 1px solid var(--border-soft);
                display: grid;
                gap: 10px;
                grid-template-columns: 84px minmax(0, 1fr);
                padding: 13px 14px;
            }

            .requests-table td::before {
                color: var(--t-light);
                content: attr(data-label);
                font-size: 10px;
                font-weight: 800;
                letter-spacing: .1em;
                line-height: 1.4;
                padding-top: 2px;
                text-transform: uppercase;
                word-break: break-word;
            }

            .requests-table td:last-child {
                border-bottom: 0;
            }

            .requests-table td>* {
                min-width: 0;
                max-width: 100%;
            }

            .requests-table tr.is-mobile-collapsed td:not([data-label="Request"]) {
                display: none;
            }

            .requests-table tr.is-mobile-collapsed td[data-label="Request"] {
                border-bottom: 0;
            }

            .request-cell-head {
                align-items: flex-start;
                display: flex;
                gap: 10px;
                justify-content: space-between;
            }

            .mobile-row-toggle {
                background: var(--bg-muted);
                border: 1px solid var(--border);
                border-radius: 10px;
                color: var(--t-muted);
                cursor: pointer;
                display: inline-flex;
                flex-shrink: 0;
                font-size: 11px;
                font-weight: 800;
                line-height: 1;
                padding: 8px 10px;
                transition: 160ms ease;
            }

            .mobile-row-toggle:hover {
                background: var(--primary-soft);
                border-color: color-mix(in oklab, var(--primary) 30%, var(--border));
                color: var(--primary);
            }

            .mobile-request-summary {
                color: var(--t-muted);
                display: flex;
                flex-wrap: wrap;
                font-size: 12px;
                font-weight: 700;
                gap: 6px 10px;
                margin-top: 8px;
            }

            .mobile-request-summary span:not(:last-child)::after {
                color: var(--t-light);
                content: "/";
                margin-left: 10px;
            }

            .requests-table td[data-label="Customer"] {
                grid-template-columns: 84px minmax(0, 1fr);
            }

            .requests-table td[data-label="Customer"] .customer-info {
                min-width: 0;
                max-width: 100%;
                overflow: hidden;
            }

            .requests-table td[data-label="Customer"] .customer-contact {
                display: block;
                font-size: 12px;
                line-height: 1.45;
                max-width: 100%;
                overflow-wrap: anywhere;
                white-space: normal;
                word-break: break-word;
            }

            .requests-table td[data-label="Customer"] .customer-phone {
                margin-top: 5px;
            }

            .status-pill {
                max-width: 100%;
                overflow-wrap: anywhere;
                white-space: normal;
            }

            .actions-col {
                text-align: left;
            }

            .action-buttons {
                width: 100%;
            }

            .table-action {
                display: flex;
                justify-content: center;
                text-align: center;
                width: 100%;
            }

            .table-action.is-danger {
                flex-shrink: 0;
                width: auto;
            }

            .datatable-footer {
                margin-left: -18px;
                margin-right: -18px;
                padding-left: 18px;
                padding-right: 18px;
            }

            .page-numbers {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 420px) {
            .requests-table td {
                grid-template-columns: 78px minmax(0, 1fr);
                padding: 12px;
            }

            .requests-table td[data-label="Customer"] {
                grid-template-columns: 78px minmax(0, 1fr);
            }

            .filter-chip {
                font-size: 11px;
                padding: 8px 10px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('requestsTable');
            const search = document.getElementById('requestSearch');
            const pageSize = document.getElementById('requestPageSize');
            const rows = Array.from(document.querySelectorAll('[data-request-row]'));
            const count = document.getElementById('visibleRequestCount');
            const empty = document.getElementById('requestSearchEmpty');
            const summary = document.getElementById('requestPageSummary');
            const prev = document.getElementById('requestPrevPage');
            const next = document.getElementById('requestNextPage');
            const pageNumbers = document.getElementById('requestPageNumbers');
            const sortButtons = Array.from(document.querySelectorAll('[data-sort]'));
            const rowToggles = Array.from(document.querySelectorAll('[data-row-toggle]'));

            if (!table || !search || rows.length === 0) {
                return;
            }

            const state = {
                page: 1,
                perPage: 10,
                sortKey: 'sent',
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
                        sensitivity: 'base'
                    });
                }

                return state.sortDirection === 'asc' ? result : -result;
            }

            function setRowExpanded(button, expanded) {
                const row = button.closest('[data-request-row]');
                const label = button.querySelector('[data-row-toggle-label]');

                if (!row) {
                    return;
                }

                row.classList.toggle('is-mobile-collapsed', !expanded);
                button.setAttribute('aria-expanded', expanded ? 'true' : 'false');

                if (label) {
                    label.textContent = expanded ? 'Minimize' : 'Display full';
                }
            }

            function renderPageButtons(totalPages) {
                pageNumbers.innerHTML = '';

                if (totalPages <= 1) {
                    return;
                }

                const current = state.page;
                const pages = Array.from(new Set([1, current - 1, current, current + 1, totalPages]))
                    .filter(function(page) {
                        return page >= 1 && page <= totalPages;
                    })
                    .sort(function(a, b) {
                        return a - b;
                    });

                pages.forEach(function(page, index) {
                    if (index > 0 && page - pages[index - 1] > 1) {
                        const spacer = document.createElement('span');
                        spacer.className = 'datatable-summary';
                        spacer.textContent = '...';
                        pageNumbers.appendChild(spacer);
                    }

                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'page-btn' + (page === current ? ' is-active' : '');
                    button.textContent = page;

                    button.addEventListener('click', function() {
                        state.page = page;
                        renderTable();
                    });

                    pageNumbers.appendChild(button);
                });
            }

            function renderTable() {
                const query = search.value.trim().toLowerCase();

                const filtered = rows
                    .filter(function(row) {
                        return row.dataset.search.includes(query);
                    })
                    .sort(compareRows);

                const total = filtered.length;
                const totalPages = state.perPage === 'all' ? 1 : Math.max(1, Math.ceil(total / state.perPage));

                state.page = Math.min(state.page, totalPages);

                const start = state.perPage === 'all' ? 0 : (state.page - 1) * state.perPage;
                const end = state.perPage === 'all' ? total : start + state.perPage;
                const pageRows = filtered.slice(start, end);

                rows.forEach(function(row) {
                    row.classList.add('is-hidden');
                });

                pageRows.forEach(function(row) {
                    row.classList.remove('is-hidden');
                    table.tBodies[0].appendChild(row);
                });

                count.textContent = total;

                empty.classList.toggle('is-hidden', total !== 0);

                summary.textContent = total === 0 ?
                    'Showing 0 requests' :
                    'Showing ' + (start + 1) + ' to ' + Math.min(end, total) + ' of ' + total + ' requests';

                prev.disabled = state.page <= 1;
                next.disabled = state.page >= totalPages;

                renderPageButtons(totalPages);
            }

            search.addEventListener('input', function() {
                state.page = 1;
                renderTable();
            });

            pageSize.addEventListener('change', function() {
                state.perPage = pageSize.value === 'all' ? 'all' : Number(pageSize.value);
                state.page = 1;
                renderTable();
            });

            prev.addEventListener('click', function() {
                if (state.page > 1) {
                    state.page -= 1;
                    renderTable();
                }
            });

            next.addEventListener('click', function() {
                state.page += 1;
                renderTable();
            });

            sortButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    const key = button.dataset.sort;

                    if (state.sortKey === key) {
                        state.sortDirection = state.sortDirection === 'asc' ? 'desc' : 'asc';
                    } else {
                        state.sortKey = key;
                        state.sortDirection = 'asc';
                    }

                    sortButtons.forEach(function(other) {
                        other.classList.remove('is-asc', 'is-desc');

                        const sortIcon = other.querySelector('.sort');

                        if (sortIcon) {
                            sortIcon.textContent = '↕';
                        }
                    });

                    button.classList.add(state.sortDirection === 'asc' ? 'is-asc' : 'is-desc');

                    const sortIcon = button.querySelector('.sort');

                    if (sortIcon) {
                        sortIcon.textContent = state.sortDirection === 'asc' ? '↑' : '↓';
                    }

                    state.page = 1;
                    renderTable();
                });
            });

            rowToggles.forEach(function(button) {
                button.addEventListener('click', function() {
                    setRowExpanded(button, button.getAttribute('aria-expanded') !== 'true');
                });
            });

            renderTable();

            document.querySelectorAll('[data-confirm-delete]').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }

                    event.preventDefault();

                    if (typeof Swal === 'undefined') {
                        if (window.confirm(form.dataset.confirmDelete)) {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        }

                        return;
                    }

                    Swal.fire({
                        title: 'Delete this service request?',
                        text: form.dataset.confirmDelete,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Delete',
                        cancelButtonText: 'Cancel',
                        confirmButtonColor: '#dc2626',
                        reverseButtons: true,
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
