{{--
    Delete account (profile.destroy, DELETE). The confirmation uses the app's own dialog pattern
    (.modal-overlay / .modal-box, as on the registry), not the Breeze Alpine modal. Errors are in the
    "userDeletion" bag, and the dialog reopens by itself when the password was wrong.
--}}
@php
    $deletionFailed = $errors->userDeletion->isNotEmpty();
@endphp
<div class="card">
    <div class="card-header">
        <div>
            <h3>{{ __('Delete Account') }}</h3>
            <p>{{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}</p>
        </div>
    </div>
    <div class="card-body">
        <p style="margin-bottom: 1rem; color: var(--text-muted);">
            {{ __('Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
        <button type="button" class="btn btn-danger" data-delete-account-open>
            <i class="bi bi-trash3 me-1" aria-hidden="true"></i>{{ __('Delete Account') }}
        </button>
    </div>
</div>

<div id="delete-account-modal" class="modal-overlay" @unless ($deletionFailed) hidden @endunless>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="delete-account-title">
        <h3 id="delete-account-title">{{ __('Are you sure you want to delete your account?') }}</h3>
        <p class="modal-sub">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
        </p>

        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label" for="delete_account_password">{{ __('Password') }}</label>
                <input type="password" id="delete_account_password" name="password" class="form-control"
                       placeholder="{{ __('Password') }}" required autocomplete="current-password">
                @foreach ($errors->userDeletion->get('password') as $message)
                    <div class="error-text">{{ $message }}</div>
                @endforeach
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-delete-account-cancel>{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-danger">{{ __('Delete Account') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var modal = document.getElementById('delete-account-modal');
        if (!modal) { return; }
        var password = document.getElementById('delete_account_password');

        function open() {
            modal.hidden = false;
            password.focus();
        }

        function close() {
            modal.hidden = true;
            password.value = '';
        }

        document.querySelector('[data-delete-account-open]').addEventListener('click', open);
        modal.querySelector('[data-delete-account-cancel]').addEventListener('click', close);
        modal.addEventListener('click', function (e) { if (e.target === modal) { close(); } });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) { close(); } });

        // Reopened because the password was wrong: put the cursor back in the field.
        if (!modal.hidden) { password.focus(); }
    })();
</script>
