
<section>

    {{-- HEADER --}}
    <div class="mb-4">
        <h5 class="fw-bold text-body mb-1">
            <i class="fas fa-lock text-warning me-2"></i>
            {{ __('Update Password') }}
        </h5>

        <p class="text-secondary small mb-0">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </div>

    {{-- FORM PASSWORD --}}
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        {{-- PASSWORD LAMA --}}
        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">
                <i class="fas fa-key me-1 text-secondary"></i>
                {{ __('Current Password') }}
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control @if($errors->updatePassword->get('current_password')) is-invalid @endif"
                autocomplete="current-password"
                placeholder="Masukkan password saat ini">

            @foreach($errors->updatePassword->get('current_password') as $error)
                <div class="invalid-feedback d-block">
                    {{ $error }}
                </div>
            @endforeach
        </div>

        {{-- PASSWORD BARU --}}
        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">
                <i class="fas fa-lock me-1 text-secondary"></i>
                {{ __('New Password') }}
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                class="form-control @if($errors->updatePassword->get('password')) is-invalid @endif"
                autocomplete="new-password"
                placeholder="Masukkan password baru">

            @foreach($errors->updatePassword->get('password') as $error)
                <div class="invalid-feedback d-block">
                    {{ $error }}
                </div>
            @endforeach

            <div class="form-text">
                Gunakan kombinasi huruf, angka, dan simbol agar lebih aman.
            </div>
        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div class="mb-4">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">
                <i class="fas fa-shield-alt me-1 text-secondary"></i>
                {{ __('Confirm Password') }}
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control @if($errors->updatePassword->get('password_confirmation')) is-invalid @endif"
                autocomplete="new-password"
                placeholder="Ulangi password baru">

            @foreach($errors->updatePassword->get('password_confirmation') as $error)
                <div class="invalid-feedback d-block">
                    {{ $error }}
                </div>
            @endforeach
        </div>

        {{-- BUTTON --}}
        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i>
                {{ __('Save Password') }}
            </button>

            @if(session('status') === 'password-updated')
                <span class="text-success small fw-semibold">
                    <i class="fas fa-check-circle me-1"></i>
                    Password berhasil diperbarui.
                </span>
            @endif

        </div>

    </form>

</section>
