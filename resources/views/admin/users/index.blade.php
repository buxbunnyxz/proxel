@extends('layouts.admin')

@section('title', 'Proxel - Users')
@section('admin-active', 'users')
@section('admin-heading', 'Users')
@section('admin-crumbs', 'Workspace | Users')

@section('content')
    <section class="card user-card">
        <div class="card-head users-head">
            <div class="card-title-wrap">
                {{-- <span class="eyebrow">Admin</span> --}}
                <h2 class="card-title">Total users : {{ $users->count() + 1 }}</h2>
            </div>
            <a class="user-button" href="{{ route('admin.users.create') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12h14"></path>
                </svg>
                Create user
            </a>
        </div>

        @if (session('success'))
            <div class="user-notice">{{ session('success') }}</div>
        @endif

        @if ($users->isEmpty())
            <div class="user-empty">No rank 1 users found.</div>
        @else
            <div class="users-toolbar">
                <label class="users-search">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <span class="sr-only">Search users</span>
                    <input type="search" id="userSearch" placeholder="Search users..." autocomplete="off">
                </label>

                <div class="users-count">
                    <span id="visibleUserCount">{{ $users->count() }}</span> of {{ $users->count() }} users
                </div>

                <label class="users-page-size">
                    Show
                    <select id="userPageSize">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">All</option>
                    </select>
                </label>
            </div>

            <div class="users-table-wrap">
                <table class="users-table data-table" id="usersTable">
                    <thead>
                        <tr>
                            <th>
                                <button type="button" class="user-sort-button" data-user-sort="name">
                                    Name <span class="sort-indicator">&#8597;</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="user-sort-button" data-user-sort="email">
                                    Email <span class="sort-indicator">&#8597;</span>
                                </button>
                            </th>
                            <th>
                                <button type="button" class="user-sort-button is-desc" data-user-sort="created">
                                    Created <span class="sort-indicator">&#8595;</span>
                                </button>
                            </th>
                            <th class="users-actions-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr data-user-row
                                data-search="{{ Str::lower($user->name . ' ' . $user->email . ' ' . $user->created_at->format('M j, Y')) }}"
                                data-sort-name="{{ Str::lower($user->name) }}"
                                data-sort-email="{{ Str::lower($user->email) }}"
                                data-sort-created="{{ $user->created_at->timestamp }}">
                                <td data-label="Name"><strong>{{ $user->name }}</strong></td>
                                <td data-label="Email">{{ $user->email }}</td>
                                <td data-label="Created">{{ $user->created_at->format('M j, Y') }}</td>
                                <td data-label="Actions" class="users-actions-column">

                                    <div class="user-actions">
                                        <a class="user-icon-button is-edit" href="{{ route('admin.users.edit', $user) }}"
                                            title="Edit user" aria-label="Edit user">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Delete this user?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="user-icon-button is-delete" type="submit" title="Delete user"
                                                aria-label="Delete user">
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

            <div class="user-empty is-hidden" id="userSearchEmpty">
                No users match your search.
            </div>

            <div class="users-datatable-footer">
                <div class="users-datatable-summary" id="userPageSummary"></div>
                <div class="users-datatable-pages">
                    <button type="button" class="users-page-button" id="userPrevPage">Previous</button>
                    <div class="users-page-numbers" id="userPageNumbers"></div>
                    <button type="button" class="users-page-button" id="userNextPage">Next</button>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script defer src="{{ asset('adminator/custom/admin-users.js') }}"></script>
@endpush
