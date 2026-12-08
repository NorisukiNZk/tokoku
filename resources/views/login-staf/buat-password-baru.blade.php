<div x-data="{ showNewPw: false, capsOn: false, pwVal: '', confirmVal: '' }" style="display: flex; flex-direction: column; gap: 1.2rem;">
    <div>
        <h1 class="tk-auth-heading">{{ $this->getHeading() }}</h1>
        <p class="tk-auth-desc">
            Buat kata sandi baru minimal 8 karakter untuk mengamankan akun operasional Anda.
        </p>
    </div>

    <form wire:submit="resetPassword" class="tk-auth-form" novalidate>
        <div>
            <label for="newpw-email" class="tk-label">Alamat Email Akun</label>
            <div class="tk-auth-input-wrap">
                <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <input
                    id="newpw-email"
                    type="email"
                    value="{{ $this->email }}"
                    disabled
                    class="tk-auth-input"
                    style="opacity: 0.78;"
                >
            </div>
        </div>

        <div>
            <label for="newpw-password" class="tk-label">Kata Sandi Baru</label>
            <div class="tk-auth-input-wrap">
                <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <input
                    id="newpw-password"
                    :type="showNewPw ? 'text' : 'password'"
                    wire:model="password"
                    x-model="pwVal"
                    @keydown="capsOn = $event.getModifierState && $event.getModifierState('CapsLock')"
                    @keyup="capsOn = $event.getModifierState && $event.getModifierState('CapsLock')"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    autofocus
                    required
                    @error('password') aria-invalid="true" aria-describedby="newpw-password-error" @enderror
                    class="tk-auth-input tk-auth-input-pw"
                >
                <button
                    type="button"
                    @click="showNewPw = !showNewPw"
                    class="tk-auth-pw-toggle"
                    :aria-pressed="showNewPw.toString()"
                    :aria-label="showNewPw ? 'Sembunyikan kata sandi baru' : 'Lihat kata sandi baru'"
                >
                    <svg x-show="!showNewPw" style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="showNewPw" x-cloak style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                    <span x-text="showNewPw ? 'Tutup' : 'Lihat'">Lihat</span>
                </button>
            </div>
            <div class="tk-pw-rules" aria-live="polite">
                <span class="tk-pw-rule" :class="pwVal.length >= 8 ? 'tk-pw-rule-ok' : ''">
                    <span aria-hidden="true" x-text="pwVal.length >= 8 ? '✓' : '○'">○</span>
                    <span>Minimal 8 karakter</span>
                </span>
                <span class="tk-pw-rule" :class="(pwVal.length >= 8 && confirmVal === pwVal) ? 'tk-pw-rule-ok' : ''">
                    <span aria-hidden="true" x-text="(pwVal.length >= 8 && confirmVal === pwVal) ? '✓' : '○'">○</span>
                    <span>Konfirmasi cocok</span>
                </span>
            </div>
            <div x-show="capsOn" x-cloak class="tk-caps-warn" role="status">
                <span>Caps Lock sedang aktif</span>
            </div>
            @error('password')
                <p id="newpw-password-error" class="tk-auth-error" role="alert">
                    <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0; margin-top: 0.08rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="newpw-confirm" class="tk-label">Ulangi Kata Sandi Baru</label>
            <div class="tk-auth-input-wrap">
                <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <input
                    id="newpw-confirm"
                    :type="showNewPw ? 'text' : 'password'"
                    wire:model="passwordConfirmation"
                    x-model="confirmVal"
                    placeholder="Ketik ulang kata sandi baru"
                    autocomplete="new-password"
                    required
                    @error('passwordConfirmation') aria-invalid="true" aria-describedby="newpw-confirm-error" @enderror
                    class="tk-auth-input"
                >
            </div>
            @error('passwordConfirmation')
                <p id="newpw-confirm-error" class="tk-auth-error" role="alert">
                    <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0; margin-top: 0.08rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="resetPassword"
            class="tk-auth-submit"
        >
            <span wire:loading wire:target="resetPassword" class="tk-spinner" aria-hidden="true"></span>
            <span wire:loading.remove wire:target="resetPassword">Simpan Kata Sandi Baru</span>
            <span wire:loading wire:target="resetPassword">Menyimpan Kata Sandi...</span>
        </button>

        <div style="text-align: center;">
            <a href="{{ $loginUrl }}" class="tk-auth-link">
                Kembali ke halaman login
            </a>
        </div>
    </form>
</div>
