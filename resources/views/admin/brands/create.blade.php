@extends('layouts.admin')

@section('title', 'Proxel - Create Brand')
@section('admin-active', 'brands')
@section('admin-heading', 'Create Brand')
@section('admin-crumbs', 'Workspace | Brands | Create')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Brands</span>
                <h2 class="card-title">Create brand</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.brands.store') }}">
            @csrf

            <div class="user-form-grid">
                <label class="user-field">
                    <span>Type</span>
                    <select name="type">
                        <option value="residential" {{ old('type', 'residential') === 'residential' ? 'selected' : '' }}>
                            Residential
                        </option>
                        <option value="commercial" {{ old('type') === 'commercial' ? 'selected' : '' }}>
                            Commercial
                        </option>
                    </select>
                    @error('type')
                        <small>{{ $message }}</small>
                    @enderror
                </label>

                <label class="user-field">
                    <span>Brand name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="191">
                    @error('name')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
            </div>

            <div class="user-form-actions">
                <a class="user-button is-secondary" href="{{ route('admin.brands.index') }}">Cancel</a>
                <button class="user-button" type="submit">Create brand</button>
            </div>
        </form>
    </section>
@endsection
