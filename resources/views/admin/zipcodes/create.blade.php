@extends('layouts.admin')

@section('title', 'Proxel - Create Zip Code')
@section('admin-active', 'zipcodes')
@section('admin-heading', 'Create Zip Code')
@section('admin-crumbs', 'Workspace | Zip Codes | Create')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Zip codes</span>
                <h2 class="card-title">Create zip code</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.zipcodes.store') }}">
            @include('admin.zipcodes._form')
        </form>
    </section>
@endsection
