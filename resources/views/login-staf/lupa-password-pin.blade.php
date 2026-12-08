<div
    x-data="{
        showPin: false,
        showNewPw: false,
        capsOn: false,
        pwVal: '',
        confirmVal: ''
    }"
    style="display: flex; flex-direction: column; gap: 1.2rem;"
>
    <div>
        <ol class="tk-auth-stepper" aria-label="Tahap pemulihan kata sandi">
            <li class="tk-auth-step {{ $verifiedUserId ? 'tk-auth-step-done' : 'tk-auth-step-active' }}">
                <span class="tk-auth-step-num" aria-hidden="true">{{ $verifiedUserId ? '✓' : '1' }}</span>
                <span>Verifikasi PIN</span>
            </li>
            <li class="tk-auth-step {{ $verifiedUserId ? 'tk-auth-step-active' : '' }}">
                <span class="tk-auth-step-num" aria-hidden="true">2</span>
                <span>Sandi Baru</span>
            </li>
        </ol>

        <h1 class="tk-auth-heading" style="margin-top: 0.55rem;">{{ $this->getHeading() }}</h1>
        <p class="tk-auth-desc">
            @if($verifiedUserId)
                Akun <strong>{{ $verifiedEmail }}</strong> terverifikasi. Buat kata sandi baru minimal 8 karakter di bawah ini.
            @else
                Masukkan email staf dan 6 digit <strong>PIN Pemulihan</strong> Anda untuk langsung mengganti kata sandi tanpa perlu membuka email.
            @endif
        </p>
    </div>

    @if(!$verifiedUserId)
        @if($isLocalDemoAllowed)
            <div class="tk-auth-alert-info" style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;">
                <span>
                    <strong>Mode Lokal:</strong> Isi cepat email &amp; PIN demo ({{ $panelId === 'admin' ? '112233' : '445566' }}).
                </span>
                <button
                    type="button"
                    wire:click="fillLocalDemoRecovery"
                    class="tk-btn tk-btn-sm"
                    style="min-height: 2.75rem;"
                >
                    Isi PIN Demo
                </button>
            </div>
        @endif

        <form wire:key="pin-step-1" wire:submit="verifyPinAndProceed" class="tk-auth-form tk-anim-enter" novalidate>
            <div>
                <label for="reset-email" class="tk-label">Alamat Email Staf</label>
                <div class="tk-auth-input-wrap">
                    <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <input
                        id="reset-email"
                        type="email"
                        wire:model="email"
                        placeholder="{{ $panelId === 'admin' ? 'admin@tokoku.local' : 'teknisi@tokoku.local' }}"
                        autocomplete="email"
                        autofocus
                        required
                        @error('email') aria-invalid="true" aria-describedby="reset-email-error" @enderror
                        class="tk-auth-input"
                    >
                </div>
                @error('email')
                    <p id="reset-email-error" class="tk-auth-error" role="alert">
                        <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0; margin-top: 0.08rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="reset-pin" class="tk-label">PIN Pemulihan 6 Digit / Kode Pemulihan Toko</label>
                <div class="tk-auth-input-wrap">
                    <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                    <input
                        id="reset-pin"
                        :type="showPin ? 'text' : 'password'"
                        wire:model="recoveryPin"
                        placeholder="Masukkan 6 angka PIN pemulihan"
                        autocomplete="off"
                        required
                        @error('recoveryPin') aria-invalid="true" aria-describedby="reset-pin-error" @enderror
                        class="tk-auth-input tk-auth-input-pw"
                    >
                    <button
                        type="button"
                        @click="showPin = !showPin"
                        class="tk-auth-pw-toggle"
                        :aria-pressed="showPin.toString()"
                        :aria-label="showPin ? 'Sembunyikan PIN' : 'Lihat PIN'"
                    >
                        <svg x-show="!showPin" style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg x-show="showPin" x-cloak style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                        <span x-text="showPin ? 'Tutup' : 'Lihat'">Lihat</span>
                    </button>
                </div>
                @error('recoveryPin')
                    <p id="reset-pin-error" class="tk-auth-error" role="alert">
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

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="verifyPinAndProceed"
                class="tk-auth-submit"
            >
                <span wire:loading wire:target="verifyPinAndProceed" class="tk-spinner" aria-hidden="true"></span>
                <span wire:loading.remove wire:target="verifyPinAndProceed">Verifikasi PIN &amp; Lanjut Ganti Sandi</span>
                <span wire:loading wire:target="verifyPinAndProceed">Memeriksa PIN...</span>
            </button>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem 0.75rem; flex-wrap: wrap;">
                <a href="{{ $loginUrl }}" class="tk-auth-link">
                    Kembali ke halaman login
                </a>

                @if($panelId === 'teknisi')
                    <a href="{{ $adminHelpWaUrl }}" target="_blank" rel="noopener noreferrer" class="tk-auth-link">
                        Lupa PIN? Minta bantuan Admin via WA
                    </a>
                @endif
            </div>
        </form>
    @else
        <form wire:key="pin-step-2" wire:submit="saveNewPassword" class="tk-auth-form tk-anim-enter" novalidate>
            <div>
                <label for="verified-new-pw" class="tk-label">Kata Sandi Baru</label>
                <div class="tk-auth-input-wrap">
                    <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <input
                        id="verified-new-pw"
                        :type="showNewPw ? 'text' : 'password'"
                        wire:model="newPassword"
                        x-model="pwVal"
                        @keydown="capsOn = $event.getModifierState && $event.getModifierState('CapsLock')"
                        @keyup="capsOn = $event.getModifierState && $event.getModifierState('CapsLock')"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        autofocus
                        required
                        @error('newPassword') aria-invalid="true" aria-describedby="verified-new-pw-error" @enderror
                        class="tk-auth-input tk-auth-input-pw"
                    >
                    <button
                        type="button"
                        @click="showNewPw = !showNewPw"
                        class="tk-auth-pw-toggle"
                        :aria-pressed="showNewPw.toString()"
                        :aria-label="showNewPw ? 'Sembunyikan sandi baru' : 'Lihat sandi baru'"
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
                    <span>Caps Lock sedang aktif</span>
                </div>
                @error('newPassword')
                    <p id="verified-new-pw-error" class="tk-auth-error" role="alert">
                        <svg style="width: 0.95rem; height: 0.95rem; flex-shrink: 0; margin-top: 0.08rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="verified-confirm-pw" class="tk-label">Ulangi Kata Sandi Baru</label>
                <div class="tk-auth-input-wrap">
                    <svg class="tk-auth-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <input
                        id="verified-confirm-pw"
                        :type="showNewPw ? 'text' : 'password'"
                        wire:model="newPasswordConfirmation"
                        x-model="confirmVal"
                        placeholder="Ketik ulang kata sandi baru"
                        autocomplete="new-password"
                        required
                        @error('newPasswordConfirmation') aria-invalid="true" aria-describedby="verified-confirm-pw-error" @enderror
                        class="tk-auth-input"
                    >
                </div>
                @error('newPasswordConfirmation')
                    <p id="verified-confirm-pw-error" class="tk-auth-error" role="alert">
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
                wire:target="saveNewPassword"
                class="tk-auth-submit"
            >
                <span wire:loading wire:target="saveNewPassword" class="tk-spinner" aria-hidden="true"></span>
                <span wire:loading.remove wire:target="saveNewPassword">Simpan Kata Sandi Baru</span>
                <span wire:loading wire:target="saveNewPassword">Menyimpan Kata Sandi...</span>
            </button>

            <div style="text-align: center;">
                <button type="button" wire:click="cancelVerification" class="tk-auth-link" style="background: transparent; border: 0;">
                    Ganti email atau batalkan
                </button>
            </div>
        </form>
    @endif
</div>
