<div x-data="{ showPw: false, capsOn: false }" style="display: flex; flex-direction: column; gap: 1.2rem;">
    <div>
        <h1 class="tk-auth-heading">{{ $this->getHeading() }}</h1>
        <p class="tk-auth-desc">
            Masukkan email staf dan kata sandi untuk mengakses ruang kerja {{ $panelId === 'admin' ? 'Admin Toko' : 'Meja Teknisi' }}.
        </p>
    </div>

    @if($isLocalDemoAllowed)
        <div class="tk-auth-alert-info" style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;">
            <span>
                <strong>Mode Lokal:</strong> Isi cepat akun demo {{ $panelId === 'admin' ? 'Admin' : 'Teknisi' }} untuk pengujian.
            </span>
            <button
                type="button"
                wire:click="fillLocalDemoAccount"
                class="tk-btn tk-btn-sm"
                style="min-height: 2.75rem;"
            >
                Isi Akun Demo
            </button>
        </div>
    @endif

    <form wire:submit="authenticate" class="tk-auth-form" novalidate>
        <div>
            <label for="login-email" class="tk-label">Alamat Email Staf</label>
            <div class="tk-auth-input-wrap">
                <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <input
                    id="login-email"
                    type="email"
                    wire:model="email"
                    placeholder="{{ $panelId === 'admin' ? 'admin@tokoku.local' : 'teknisi@tokoku.local' }}"
                    autocomplete="username"
                    autofocus
                    required
                    @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror
                    class="tk-auth-input"
                >
            </div>
            @error('email')
                <p id="login-email-error" class="tk-auth-error" role="alert">
                    <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0; margin-top: 0.08rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <div class="tk-auth-label-row">
                <label for="login-password" class="tk-label" style="margin-bottom: 0;">Kata Sandi</label>
                @if($hasPasswordReset && $passwordResetUrl)
                    <a href="{{ $passwordResetUrl }}" class="tk-auth-link tk-auth-link-compact">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="tk-auth-input-wrap">
                <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <input
                    id="login-password"
                    :type="showPw ? 'text' : 'password'"
                    wire:model="password"
                    @keydown="capsOn = $event.getModifierState && $event.getModifierState('CapsLock')"
                    @keyup="capsOn = $event.getModifierState && $event.getModifierState('CapsLock')"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    required
                    @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                    class="tk-auth-input tk-auth-input-pw"
                >
                <button
                    type="button"
                    @click="showPw = !showPw"
                    class="tk-auth-pw-toggle"
                    :aria-pressed="showPw.toString()"
                    :aria-label="showPw ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                >
                    <svg x-show="!showPw" style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="showPw" x-cloak style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                    <span x-text="showPw ? 'Tutup' : 'Lihat'">Lihat</span>
                </button>
            </div>
            <div
                x-show="capsOn"
                x-cloak
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="tk-caps-warn"
                role="status"
            >
                <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                <span>Caps Lock sedang aktif</span>
            </div>
            @error('password')
                <p id="login-password-error" class="tk-auth-error" role="alert">
                    <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0; margin-top: 0.08rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        @include('login-staf.kotak-recaptcha', [
            'recaptchaConfigured' => $recaptchaConfigured,
            'recaptchaSiteKey' => $recaptchaSiteKey,
            'isUsingTestKey' => $isUsingTestKey,
        ])

        <label for="login-remember" style="display: inline-flex; align-items: center; gap: 0.6rem; min-height: 2.75rem; font-size: 0.84rem; color: var(--tk-ink);">
            <input id="login-remember" type="checkbox" wire:model="remember" style="width: 1.05rem; height: 1.05rem; accent-color: var(--tk-accent);">
            <span>Ingat sesi saya di perangkat ini</span>
        </label>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="authenticate"
            class="tk-auth-submit"
        >
            <span wire:loading wire:target="authenticate" class="tk-spinner" aria-hidden="true"></span>
            <span wire:loading.remove wire:target="authenticate">
                Masuk ke {{ $panelId === 'admin' ? 'Panel Admin' : 'Meja Teknisi' }}
            </span>
            <span wire:loading wire:target="authenticate">Memverifikasi Akses...</span>
        </button>
    </form>
</div>
