@php
    $livewire ??= null;
    $panel = filament()->getCurrentPanel();
    $panelId = $panel?->getId() ?? 'admin';
    $isAdmin = $panelId === 'admin';
    $store = \App\Models\StoreSetting::current();

    $liveStats = \Illuminate\Support\Facades\Cache::remember('tokoku.auth.public_pulse', 60, static function (): array {
        return [
            'products' => \App\Models\Product::query()->where('availability_status', 'available')->where('stock', '>', 0)->count(),
            'catalog_parts' => \App\Models\PcCatalogPart::query()->count(),
            'active_queue' => \App\Models\ServiceTicket::query()->whereIn('status', ['booked', 'diagnosing', 'waiting_approval', 'in_progress', 'testing_qc'])->count(),
        ];
    });
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div
        x-data="{
            isDark: document.documentElement.classList.contains('dark'),
            toggleTheme() {
                this.isDark = !this.isDark;
                document.documentElement.classList.toggle('dark', this.isDark);
                try {
                    localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
                    localStorage.setItem('tokoku_theme', this.isDark ? 'dark' : 'light');
                } catch (e) {}
                window.dispatchEvent(new CustomEvent('tokoku-theme-changed', { detail: { isDark: this.isDark } }));
            }
        }"
        class="tk-auth-shell"
    >
        <div class="tk-auth-card">
            <aside aria-label="Ringkasan Ruang Operasional Staf" class="tk-auth-showcase">
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <a href="{{ url('/') }}" class="tk-auth-wordmark">
                            <span class="tk-auth-mark" aria-hidden="true">{{ strtoupper(substr($store->store_name, 0, 1)) }}</span>
                            <span style="display: flex; flex-direction: column; line-height: 1.2;">
                                <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 1.05rem; color: #F8FAFC;">{{ $store->store_name }}</span>
                                <span style="font-size: 0.75rem; color: #CBD5E1;">{{ $isAdmin ? 'Portal Admin Toko' : 'Portal Meja Teknisi' }}</span>
                            </span>
                        </a>
                    </div>

                    <div>
                        <h2 class="tk-auth-showcase-title">
                            {{ $isAdmin ? 'Pusat Kendali Katalog & Operasional Bengkel' : 'Papan Antrean Servis & Uji Suhu QC' }}
                        </h2>
                        <p class="tk-auth-showcase-desc">
                            {{ $isAdmin
                                ? 'Kelola stok part baru dan second, pantau laporan omzet bengkel, ekspor CSV, serta audit seluruh perubahan staf dalam satu panel.'
                                : 'Klaim unit masuk di papan 4 lajur, unggah dokumentasi foto before/after, cetak stiker QR termal, dan catat penurunan suhu QC.' }}
                        </p>
                    </div>

                    <div class="tk-auth-ledger" aria-label="Status Data Database Toko Saat Ini">
                        <div class="tk-auth-ledger-head">
                            <span>Kondisi Database Toko</span>
                            <span class="tk-mono" style="font-weight: 600;">Data Nyata</span>
                        </div>
                        <div class="tk-auth-ledger-row">
                            <span class="tk-auth-ledger-label">Produk Etalase Siap Jual</span>
                            <span class="tk-auth-ledger-val">{{ number_format($liveStats['products'], 0, ',', '.') }} SKU</span>
                        </div>
                        <div class="tk-auth-ledger-row">
                            <span class="tk-auth-ledger-label">Referensi Part Rakit PC</span>
                            <span class="tk-auth-ledger-val">{{ number_format($liveStats['catalog_parts'], 0, ',', '.') }} Part</span>
                        </div>
                        <div class="tk-auth-ledger-row">
                            <span class="tk-auth-ledger-label">Antrean Bengkel Berjalan</span>
                            <span class="tk-auth-ledger-val">{{ number_format($liveStats['active_queue'], 0, ',', '.') }} Unit</span>
                        </div>
                    </div>

                    <ul class="tk-auth-scope-list">
                        @if($isAdmin)
                            <li class="tk-auth-scope-item">
                                <svg class="tk-auth-scope-ico" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Kontrol stok cepat, laporan omzet SVG, dan log audit read-only.</span>
                            </li>
                            <li class="tk-auth-scope-item">
                                <svg class="tk-auth-scope-ico" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Kelola akun teknisi, tarif dasar toko, dan sinkronisasi part Rakit PC.</span>
                            </li>
                        @else
                            <li class="tk-auth-scope-item">
                                <svg class="tk-auth-scope-ico" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Pemakaian sparepart bengkel langsung menyinkronkan stok etalase.</span>
                            </li>
                            <li class="tk-auth-scope-item">
                                <svg class="tk-auth-scope-ico" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                <span>Cetak stiker QR termal 58mm/80mm langsung dari kartu tiket servis.</span>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="tk-auth-showcase-foot">
                    <a href="{{ url('/') }}" class="tk-auth-ink-btn">
                        <span>Kembali ke Etalase</span>
                    </a>
                    @if($isAdmin)
                        <a href="{{ url('/teknisi/login') }}" class="tk-auth-ink-btn">
                            <span>Buka Login Teknisi</span>
                        </a>
                    @else
                        <a href="{{ url('/admin/login') }}" class="tk-auth-ink-btn">
                            <span>Buka Login Admin</span>
                        </a>
                    @endif
                </div>
            </aside>

            <main class="tk-auth-form-pane">
                <header class="tk-auth-topbar">
                    <a href="{{ url('/') }}" class="tk-auth-mobile-brand">
                        <span class="tk-auth-mark" style="width: 2rem; height: 2rem; font-size: 0.88rem;" aria-hidden="true">{{ strtoupper(substr($store->store_name, 0, 1)) }}</span>
                        <span>{{ $store->store_name }}</span>
                    </a>

                    <nav aria-label="Pilih Portal Masuk Staf" class="tk-auth-role-switch">
                        <a
                            href="{{ url('/admin/login') }}"
                            class="tk-auth-role-tab {{ $isAdmin ? 'tk-auth-role-tab-active' : '' }}"
                            @if($isAdmin) aria-current="page" @endif
                        >
                            <span>Admin Toko</span>
                        </a>
                        <a
                            href="{{ url('/teknisi/login') }}"
                            class="tk-auth-role-tab {{ ! $isAdmin ? 'tk-auth-role-tab-active' : '' }}"
                            @if(! $isAdmin) aria-current="page" @endif
                        >
                            <span>Meja Teknisi</span>
                        </a>
                    </nav>

                    <button
                        type="button"
                        @click="toggleTheme()"
                        class="tk-auth-theme-btn"
                        :aria-pressed="isDark.toString()"
                        :aria-label="isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
                    >
                        <svg x-show="!isDark" style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                        <svg x-show="isDark" x-cloak style="width: 1rem; height: 1rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                        <span x-text="isDark ? 'Terang' : 'Gelap'">Gelap</span>
                    </button>
                </header>

                <div class="tk-auth-main-slot">
                    {{ $slot }}
                </div>

                <footer class="tk-auth-footer">
                    <span>Batas 5 percobaan login · Proteksi Google reCAPTCHA v2</span>
                    <div style="display: inline-flex; align-items: center; gap: 0.85rem; flex-wrap: wrap;">
                        <span>{{ $store->operating_hours }}</span>
                        <a href="{{ url('/') }}" class="tk-auth-mobile-home">Kembali ke Etalase</a>
                    </div>
                </footer>
            </main>
        </div>
    </div>
</x-filament-panels::layout.base>
