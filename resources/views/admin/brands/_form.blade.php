@csrf

@php
    $currentStatus = old('status', isset($brand) ? ($brand->status ? '1' : '0') : '1');
@endphp

<div class="user-form-grid">
    <label class="user-field">
        <span>Type</span>
        <select name="type">
            <option value="residential"
                {{ old('type', $brand->type ?? 'residential') === 'residential' ? 'selected' : '' }}>
                Residential
            </option>
            <option value="commercial" {{ old('type', $brand->type ?? '') === 'commercial' ? 'selected' : '' }}>
                Commercial
            </option>
        </select>
        @error('type')
            <small>{{ $message }}</small>
        @enderror
    </label>

    <label class="user-field">
        <span>Brand name</span>
        <input type="text" name="name" value="{{ old('name', $brand->name ?? '') }}" required maxlength="191">
        @error('name')
            <small>{{ $message }}</small>
        @enderror
    </label>

    <label class="user-field">
        <span>Status</span>
        <select name="status">
            <option value="1" {{ $currentStatus == '1' ? 'selected' : '' }}>On</option>
            <option value="0" {{ $currentStatus == '0' ? 'selected' : '' }}>Off</option>
        </select>
        @error('status')
            <small>{{ $message }}</small>
        @enderror
    </label>
</div>

<div class="user-form-actions">
    <a class="user-button is-secondary" href="{{ route('admin.brands.index') }}">Cancel</a>
    <button class="user-button" type="submit">{{ isset($brand) ? 'Save changes' : 'Create brand' }}</button>
</div>
