@extends('layouts.admin')

@section('title', 'Proxel - Edit User')
@section('admin-active', 'users')
@section('admin-heading', 'Edit User')
@section('admin-crumbs', 'Workspace | Users | Edit')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Users</span>
                <h2 class="card-title">Edit {{ $user->name }}</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @method('PUT')
            @include('admin.users._form')
        </form>
    </section>
@endsection
