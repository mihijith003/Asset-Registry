{{-- Password change (password.update, PUT). Errors are in the "updatePassword" bag. --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3>{{ __('Update Password') }}</h3>
            <p>{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
        </div>
    </div>
    <div class="card-body">
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="update_password_current_password">{{ __('Current Password') }} <span class="required">*</span></label>
                    <input type="password" id="update_password_current_password" name="current_password" class="form-control"
                           required autocomplete="current-password">
                    @foreach ($errors->updatePassword->get('current_password') as $message)
                        <div class="error-text">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="form-group">
                    <label class="form-label" for="update_password_password">{{ __('New Password') }} <span class="required">*</span></label>
                    <input type="password" id="update_password_password" name="password" class="form-control"
                           required autocomplete="new-password">
                    @foreach ($errors->updatePassword->get('password') as $message)
                        <div class="error-text">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="form-group">
                    <label class="form-label" for="update_password_password_confirmation">{{ __('Confirm Password') }} <span class="required">*</span></label>
                    <input type="password" id="update_password_password_confirmation" name="password_confirmation" class="form-control"
                           required autocomplete="new-password">
                    @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                        <div class="error-text">{{ $message }}</div>
                    @endforeach
                </div>
            </div>

            <div class="form-actions">
                @if (session('status') === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                       class="form-hint" style="margin: 0 auto 0 0;">{{ __('Saved.') }}</p>
                @endif
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
