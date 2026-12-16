
<section>

    {{-- HEADER --}}
    <div class="mb-4">
        <h5 class="fw-bold text-body mb-1">
            <i class="fas fa-user-edit text-info me-2"></i>
            {{ __('Profile Information') }}
        </h5>

        <p class="text-secondary small mb-0">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </div>

    {{-- FORM VERIFIKASI EMAIL --}}
    <form id="send-verification"
        method="post"
        action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- FORM PROFILE --}}
    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        {{-- NAMA --}}
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">
                <i class="fas fa-user me-1 text-secondary"></i>
                {{ __('Name') }}
            </label>

            <input
                id="name"
                name="name"
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap">

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- EMAIL --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">
                <i class="fas fa-envelope me-1 text-secondary"></i>
                {{ __('Email') }}
            </label>

            <input
                id="email"
                name="email"
                type="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                placeholder="Masukkan alamat email">

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        {{-- VERIFIKASI EMAIL --}}
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

            <div class="alert alert-warning">

                <div class="d-flex align-items-start gap-2">

                    <i class="fas fa-exclamation-triangle mt-1"></i>

                    <div>
                        <strong class="d-block mb-1">
                            Email Belum Diverifikasi
                        </strong>

                        <p class="small mb-2">
                            {{ __('Your email address is unverified.') }}
                        </p>

                        <button
                            form="send-verification"
                            type="submit"
                            class="btn btn-sm btn-outline-warning">

                            <i class="fas fa-paper-plane me-1"></i>
                            Kirim Ulang Email Verifikasi

                        </button>

                        @if(session('status') === 'verification-link-sent')
                            <div class="text-success small fw-semibold mt-2">
                                <i class="fas fa-check-circle me-1"></i>
                                {{ __('A new verification link has been sent to your email address.') }}
                            </div>
                        @endif

                    </div>

                </div>

            </div>

        @endif

        {{-- BUTTON --}}
        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 pt-2">

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i>
                {{ __('Save Changes') }}
            </button>

            @if(session('status') === 'profile-updated')
                <span class="text-success small fw-semibold">
                    <i class="fas fa-check-circle me-1"></i>
                    Profil berhasil diperbarui.
                </span>
            @endif

        </div>

    </form>

</section>
