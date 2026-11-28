@extends('layouts.admin')

@section('title', 'Proxel - Admin Profile')
@section('admin-active', 'profile')
@section('admin-heading', 'Profile')
@section('admin-crumbs', 'Workspace | Profile')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Profile</span>
                <h2 class="card-title">Change name</h2>
            </div>
        </div>

        @if (session('success'))
            <div class="user-notice">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.profile.name') }}">
            @csrf
            @method('PUT')

            <div class="user-form-grid">
                <label class="user-field">
                    <span>Name</span>
                    <input type="text" name="name" placeholder="{{ auth()->user()->name }}" maxlength="191">
                    @error('name')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
            </div>

            <div class="user-form-actions">
                <button class="user-button" type="submit">Update name</button>
            </div>
        </form>
    </section>

    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Profile</span>
                <h2 class="card-title">Change password</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.password') }}">
            @csrf
            @method('PUT')

            <div class="user-form-grid">
                <label class="user-field">
                    <span>Old password</span>
                    <input type="password" name="current_password" required>
                    @error('current_password')
                        <small>{{ $message }}</small>
                    @enderror
                </label>

                <label class="user-field">
                    <span>New password</span>
                    <input type="password" name="password" required minlength="6">
                    @error('password')
                        <small>{{ $message }}</small>
                    @enderror
                </label>

                <label class="user-field">
                    <span>Confirm new password</span>
                    <input type="password" name="password_confirmation" required minlength="6">
                </label>
            </div>

            <div class="user-form-actions">
                <button class="user-button" type="submit">Update password</button>
            </div>
        </form>
    </section>
@endsection
