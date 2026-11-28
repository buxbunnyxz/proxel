@extends('layouts.admin')

@section('title', 'Proxel - Admin Dashboard')
@section('admin-active', 'dashboard')
@section('admin-heading', 'Dashboard')
@section('admin-crumbs', 'Workspace | Dashboard')

@section('content')
    <section class="dashboard-grid" aria-label="Dashboard stats">
        <a class="dashboard-stat-card is-primary" href="{{ route('admin.service_requests') }}">
            <div class="stat-icon">
                <i class="bi bi-clipboard-check" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Total requests</span>
                <strong class="stat-value">{{ number_format($stats['total_requests'] ?? 0) }}</strong>
                <span class="stat-meta">All service requests</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-green" href="{{ route('admin.service_requests', ['date' => 'today']) }}">
            <div class="stat-icon">
                <i class="bi bi-calendar2-check" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Today</span>
                <strong class="stat-value">{{ number_format($stats['today_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Requests received today</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-blue" href="{{ route('admin.service_requests', ['kind' => 'residential']) }}">
            <div class="stat-icon">
                <i class="bi bi-house-door" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Residential</span>
                <strong class="stat-value">{{ number_format($stats['residential_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Home appliance requests</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-purple" href="{{ route('admin.service_requests', ['kind' => 'commercial']) }}">
            <div class="stat-icon">
                <i class="bi bi-building" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Commercial</span>
                <strong class="stat-value">{{ number_format($stats['commercial_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Business service requests</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-teal" href="{{ route('admin.service_requests', ['dispatch' => 'assigned']) }}">
            <div class="stat-icon">
                <i class="bi bi-person-check" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Dispatched</span>
                <strong class="stat-value">{{ number_format($stats['dispatched_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Assigned to a technician</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-amber" href="{{ route('admin.service_requests', ['dispatch' => 'unassigned']) }}">
            <div class="stat-icon">
                <i class="bi bi-person-dash" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Unassigned</span>
                <strong class="stat-value">{{ number_format($stats['unassigned_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Need dispatch review</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-green" href="{{ route('admin.service_requests', ['payment' => 'paid']) }}">
            <div class="stat-icon">
                <i class="bi bi-credit-card-2-front" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Paid</span>
                <strong class="stat-value">{{ number_format($stats['paid_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Payment marked complete</span>
            </div>
        </a>

        <a class="dashboard-stat-card is-red" href="{{ route('admin.service_requests', ['payment' => 'unpaid']) }}">
            <div class="stat-icon">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
            </div>
            <div>
                <span class="stat-label">Unpaid</span>
                <strong class="stat-value">{{ number_format($stats['unpaid_requests'] ?? 0) }}</strong>
                <span class="stat-meta">Payment not yet marked paid</span>
            </div>
        </a>
    </section>

    <section class="dashboard-panels">
        <div class="card dashboard-panel">
            <div class="card-head dashboard-panel-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Overview</span>
                    <h2 class="card-title">Request mix</h2>
                </div>
            </div>

            @php
                $totalRequests = max((int) ($stats['total_requests'] ?? 0), 1);
                $residentialPercent = round((($stats['residential_requests'] ?? 0) / $totalRequests) * 100);
                $commercialPercent = round((($stats['commercial_requests'] ?? 0) / $totalRequests) * 100);
                $dispatchedPercent = round((($stats['dispatched_requests'] ?? 0) / $totalRequests) * 100);
            @endphp

            <div class="metric-list">
                <div class="metric-row">
                    <div>
                        <strong>Residential</strong>
                        <span>{{ number_format($stats['residential_requests'] ?? 0) }} requests</span>
                    </div>
                    <div class="metric-bar" aria-hidden="true">
                        <span style="width: {{ $residentialPercent }}%"></span>
                    </div>
                    <em>{{ $residentialPercent }}%</em>
                </div>

                <div class="metric-row">
                    <div>
                        <strong>Commercial</strong>
                        <span>{{ number_format($stats['commercial_requests'] ?? 0) }} requests</span>
                    </div>
                    <div class="metric-bar" aria-hidden="true">
                        <span style="width: {{ $commercialPercent }}%"></span>
                    </div>
                    <em>{{ $commercialPercent }}%</em>
                </div>

                <div class="metric-row">
                    <div>
                        <strong>Dispatched</strong>
                        <span>{{ number_format($stats['dispatched_requests'] ?? 0) }} assigned</span>
                    </div>
                    <div class="metric-bar" aria-hidden="true">
                        <span style="width: {{ $dispatchedPercent }}%"></span>
                    </div>
                    <em>{{ $dispatchedPercent }}%</em>
                </div>
            </div>
        </div>

        <div class="card dashboard-panel">
            <div class="card-head dashboard-panel-head">
                <div class="card-title-wrap">
                    <span class="eyebrow">Latest</span>
                    <h2 class="card-title">Recent requests</h2>
                </div>

                <a class="dashboard-link" href="{{ route('admin.service_requests') }}">View all</a>
            </div>

            @if ($recentRequests->isEmpty())
                <div class="dashboard-empty">
                    <i class="bi bi-inbox" aria-hidden="true"></i>
                    <strong>No requests yet</strong>
                    <span>New requests will appear here.</span>
                </div>
            @else
                <div class="recent-list">
                    @foreach ($recentRequests as $request)
                        <a class="recent-item" href="{{ route('admin.service_request.show', $request) }}">
                            <div>
                                <strong>{{ $request->formatted_request_id }}</strong>
                                <span>{{ $request->name ?: 'Unknown customer' }}</span>
                            </div>

                            <div class="recent-meta">
                                <span
                                    class="recent-badge {{ $request->request_kind === 'commercial' ? 'is-commercial' : 'is-residential' }}">
                                    {{ ucfirst($request->request_kind ?? 'residential') }}
                                </span>
                                <time>{{ optional($request->sent_at ?: $request->created_at)->format('M j') }}</time>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .dashboard-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 18px;
        }

        .dashboard-stat-card {
            align-items: flex-start;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
            color: var(--t-base);
            display: flex;
            gap: 14px;
            min-height: 132px;
            padding: 18px;
            text-decoration: none;
            transition: border-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
        }

        a.dashboard-stat-card:hover {
            border-color: color-mix(in oklab, var(--stat-color) 42%, var(--border-soft));
            box-shadow: var(--shadow-md);
            color: var(--t-base);
            text-decoration: none;
            transform: translateY(-1px);
        }

        .stat-icon {
            align-items: center;
            background: color-mix(in oklab, var(--stat-color) 13%, transparent);
            border-radius: 8px;
            color: var(--stat-color);
            display: flex;
            flex: 0 0 42px;
            font-size: 20px;
            height: 42px;
            justify-content: center;
            width: 42px;
        }

        .dashboard-stat-card.is-primary {
            --stat-color: var(--primary);
        }

        .dashboard-stat-card.is-green {
            --stat-color: #16a34a;
        }

        .dashboard-stat-card.is-blue {
            --stat-color: #2563eb;
        }

        .dashboard-stat-card.is-purple {
            --stat-color: #7c3aed;
        }

        .dashboard-stat-card.is-teal {
            --stat-color: #0f766e;
        }

        .dashboard-stat-card.is-amber {
            --stat-color: #d97706;
        }

        .dashboard-stat-card.is-red {
            --stat-color: #dc2626;
        }

        .stat-label,
        .stat-meta {
            color: var(--t-muted);
            display: block;
            font-size: 12px;
            font-weight: 800;
        }

        .stat-label {
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .stat-value {
            color: var(--t-base);
            display: block;
            font-size: 30px;
            line-height: 1.15;
            margin: 8px 0 4px;
        }

        .dashboard-panels {
            display: grid;
            gap: 18px;
            grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
        }

        .dashboard-panel {
            display: block;
            min-width: 0;
        }

        .dashboard-panel-head {
            align-items: center;
            display: flex;
            justify-content: space-between;
            gap: 14px;
        }

        .dashboard-link {
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--t-muted);
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 800;
            padding: 8px 12px;
            text-decoration: none;
        }

        .dashboard-link:hover {
            background: var(--primary-soft);
            border-color: color-mix(in oklab, var(--primary) 30%, var(--border));
            color: var(--primary);
            text-decoration: none;
        }

        .metric-list {
            display: grid;
            gap: 18px;
            padding: 4px 24px 24px;
        }

        .metric-row {
            align-items: center;
            display: grid;
            gap: 14px;
            grid-template-columns: 128px minmax(0, 1fr) 42px;
        }

        .metric-row strong,
        .metric-row span,
        .metric-row em {
            display: block;
        }

        .metric-row strong {
            color: var(--t-base);
            font-size: 14px;
        }

        .metric-row span,
        .metric-row em {
            color: var(--t-muted);
            font-size: 12px;
            font-style: normal;
            font-weight: 800;
        }

        .metric-bar {
            background: var(--bg-muted);
            border-radius: 999px;
            height: 10px;
            overflow: hidden;
        }

        .metric-bar span {
            background: var(--primary);
            border-radius: inherit;
            height: 100%;
            min-width: 4px;
        }

        .recent-list {
            display: grid;
        }

        .recent-item {
            align-items: center;
            border-top: 1px solid var(--border-soft);
            color: var(--t-base);
            display: flex;
            gap: 14px;
            justify-content: space-between;
            min-width: 0;
            padding: 15px 24px;
            text-decoration: none;
            transition: background 160ms ease;
        }

        .recent-item:hover {
            background: var(--bg-hover);
            color: var(--t-base);
            text-decoration: none;
        }

        .recent-item strong,
        .recent-item span {
            display: block;
        }

        .recent-item strong {
            font-family: 'JetBrains Mono', monospace;
            font-size: 13px;
        }

        .recent-item span {
            color: var(--t-muted);
            font-size: 12px;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .recent-meta {
            align-items: flex-end;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            gap: 7px;
        }

        .recent-badge {
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            line-height: 1;
            padding: 7px 9px;
        }

        .recent-badge.is-residential {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .recent-badge.is-commercial {
            background: var(--purple-soft);
            color: var(--purple);
        }

        .recent-meta time {
            color: var(--t-muted);
            font-size: 12px;
            font-weight: 800;
        }

        .dashboard-empty {
            align-items: center;
            color: var(--t-muted);
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-height: 210px;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }

        .dashboard-empty i {
            font-size: 28px;
        }

        .dashboard-empty strong {
            color: var(--t-base);
        }

        @media (max-width: 1180px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-panels {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-stat-card {
                min-height: 0;
            }

            .dashboard-panel-head {
                align-items: flex-start;
                flex-direction: column;
            }

            .dashboard-link {
                text-align: center;
                width: 100%;
            }

            .metric-list {
                padding: 0 18px 18px;
            }

            .metric-row {
                align-items: stretch;
                gap: 8px;
                grid-template-columns: 1fr;
            }

            .recent-item {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 18px;
            }

            .recent-meta {
                align-items: flex-start;
                flex-direction: row;
                justify-content: space-between;
                width: 100%;
            }
        }
    </style>
@endpush
