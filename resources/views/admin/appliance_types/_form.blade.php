@csrf

@php
    $currentStatus = old('status', isset($type) ? ($type->status ? '1' : '0') : '1');
@endphp

<div class="user-form-grid">
    <label class="user-field">
        <span>French name</span>
        <input type="text" name="name_fr" value="{{ old('name_fr', $type->name_fr ?? '') }}" required maxlength="191">
        @error('name_fr')
            <small>{{ $message }}</small>
        @enderror
    </label>

    <label class="user-field">
        <span>English name</span>
        <input type="text" name="name_en" value="{{ old('name_en', $type->name_en ?? '') }}" required maxlength="191">
        @error('name_en')
            <small>{{ $message }}</small>
        @enderror
    </label>

    @isset($type)
        <label class="user-field">
            <span>Status</span>
            <select name="status">
                <option value="1" {{ $currentStatus == '1' ? 'selected' : '' }}>On</option>
                <option value="0" {{ $currentStatus == '0' ? 'selected' : '' }}>Off</option>
            </select>
        </label>
    @endisset
</div>

<div class="user-form-actions">
    <a class="user-button is-secondary" href="{{ route('admin.appliance_types.index') }}">Cancel</a>
    <button class="user-button" type="submit">{{ isset($type) ? 'Save changes' : 'Create appliance type' }}</button>
</div>
