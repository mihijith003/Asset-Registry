{{-- Name / email, and the e-mail verification resend (profile.update, PATCH). Errors are in the default bag. --}}
<div class="card">
    <div class="card-header">
        <div>
            <h3>{{ __('Profile Information') }}</h3>
            <p>{{ __("Update your account's profile information and email address.") }}</p>
        </div>
    </div>
    <div class="card-body">
        {{-- Posted by the "re-send" button below (a form cannot be nested inside another form). --}}
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="name">{{ __('Name') }} <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control"
                           required autofocus autocomplete="name">
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">{{ __('Email') }} <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control"
                           required autocomplete="username">
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <p class="form-hint">
                            {{ __('Your email address is unverified.') }}
                            <button type="submit" form="send-verification" class="btn btn-secondary" style="padding: 0.15rem 0.5rem;">
                                {{ __('Re-send verification email') }}
                            </button>
                        </p>
                        @if (session('status') === 'verification-link-sent')
                            <div class="alert alert-success" style="margin-top: 0.5rem;">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="form-actions">
                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                       class="form-hint" style="margin: 0 auto 0 0;">{{ __('Saved.') }}</p>
                @endif
                <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
