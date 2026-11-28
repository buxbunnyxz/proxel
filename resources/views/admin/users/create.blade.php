@extends('layouts.admin')

@section('title', 'Proxel - Create User')
@section('admin-active', 'users')
@section('admin-heading', 'Create User')
@section('admin-crumbs', 'Workspace | Users | Create')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Users</span>
                <h2 class="card-title">Create rank 1 user</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @include('admin.users._form')
        </form>
    </section>
@endsection
