@extends('layouts.admin')

@section('title', 'Proxel - Edit Appliance Type')
@section('admin-active', 'appliance_types')
@section('admin-heading', 'Edit Appliance Type')
@section('admin-crumbs', 'Workspace | Appliance types | Edit')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Appliance types</span>
                <h2 class="card-title">Edit {{ $type->name_en }}</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.appliance_types.update', $type) }}">
            @method('PUT')
            @include('admin.appliance_types._form')
        </form>
    </section>
@endsection
