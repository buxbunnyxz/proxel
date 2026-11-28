@extends('layouts.admin')

@section('title', 'Proxel - Edit Brand')
@section('admin-active', 'brands')
@section('admin-heading', 'Edit Brand')
@section('admin-crumbs', 'Workspace | Brands | Edit')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Brands</span>
                <h2 class="card-title">Edit {{ $brand->name }}</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.brands.update', $brand) }}">
            @method('PUT')
            @include('admin.brands._form')
        </form>
    </section>
@endsection
