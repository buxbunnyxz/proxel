@csrf

<div class="user-form-grid">
    <label class="user-field">
        <span>Name</span>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required maxlength="191">
        @error('name') <small>{{ $message }}</small> @enderror
    </label>

    <label class="user-field">
        <span>Email</span>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required maxlength="191">
        @error('email') <small>{{ $message }}</small> @enderror
    </label>

    <label class="user-field">
        <span>Password {{ isset($user) ? '(leave blank to keep current password)' : '' }}</span>
        <input type="password" name="password" {{ isset($user) ? '' : 'required' }} minlength="6">
        @error('password') <small>{{ $message }}</small> @enderror
    </label>

    <label class="user-field">
        <span>Confirm password</span>
        <input type="password" name="password_confirmation" {{ isset($user) ? '' : 'required' }} minlength="6">
    </label>
</div>

<div class="user-form-actions">
    <a class="user-button is-secondary" href="{{ route('admin.users.index') }}">Cancel</a>
    <button class="user-button" type="submit">{{ isset($user) ? 'Save changes' : 'Create user' }}</button>
</div>
