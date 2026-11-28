@extends('layouts.admin')

@section('title', 'Proxel - Create Appliance Type')
@section('admin-active', 'appliance_types')
@section('admin-heading', 'Create Appliance Type')
@section('admin-crumbs', 'Workspace | Appliance types | Create')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Appliance types</span>
                <h2 class="card-title">Create appliance type</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.appliance_types.store') }}">
            @include('admin.appliance_types._form')
        </form>
    </section>
@endsection
