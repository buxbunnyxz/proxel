@csrf

@php
    $currentStatus = old('status', isset($zipcode) ? ($zipcode->status ? '1' : '0') : '1');
@endphp

<div class="user-form-grid">
    <label class="user-field">
        <span>Zip code</span>
        <input type="text" name="zip" value="{{ old('zip', $zipcode->zip ?? '') }}" required maxlength="10">
        @error('zip') <small>{{ $message }}</small> @enderror
    </label>

    <label class="user-field">
        <span>Status</span>
        <select name="status">
            <option value="1" {{ $currentStatus == '1' ? 'selected' : '' }}>On</option>
            <option value="0" {{ $currentStatus == '0' ? 'selected' : '' }}>Off</option>
        </select>
        @error('status') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="user-form-actions">
    <a class="user-button is-secondary" href="{{ route('admin.zipcodes.index') }}">Cancel</a>
    <button class="user-button" type="submit">{{ isset($zipcode) ? 'Save changes' : 'Create zip code' }}</button>
</div>
