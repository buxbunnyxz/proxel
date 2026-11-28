@extends('layouts.admin')

@section('title', 'Proxel - Edit Zip Code')
@section('admin-active', 'zipcodes')
@section('admin-heading', 'Edit Zip Code')
@section('admin-crumbs', 'Workspace | Zip Codes | Edit')

@section('content')
    <section class="card user-card">
        <div class="card-head">
            <div class="card-title-wrap">
                <span class="eyebrow">Zip codes</span>
                <h2 class="card-title">Edit {{ $zipcode->zip }}</h2>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.zipcodes.update', $zipcode) }}">
            @method('PUT')
            @include('admin.zipcodes._form')
        </form>
    </section>
@endsection
