<?php

namespace Tests\Feature;

use App\WebPublik\KatalogTokoPage;
use App\WebPublik\RakitPcPage;
use App\WebPublik\LayananServisPage;
use App\Models\PcBuild;
use App\Models\Product;
use App\Models\ServiceTicket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TokokuApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_storefront_pages_render_cleanly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sorotan Unit Pilihan')
            ->assertSee('Pilih Kategori Cepat')
            ->assertSee('Pilihan Barang Hari Ini')
            ->assertSee('Perbandingan Barang Berdampingan')
            ->assertSee('manifest.webmanifest')
            ->assertSee('Navigasi Bawah Seluler')
            ->assertSee('Barang Tersimpan');

        $this->assertFileExists(public_path('manifest.webmanifest'));
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));
        $this->assertFileExists(public_path('icons/icon-192.png'));
        $this->assertFileExists(public_path('icons/icon-512.png'));
        $this->assertFileExists(public_path('icons/apple-touch-icon.png'));

        $product = Product::query()->firstOrFail();
        $this->get('/barang/' . $product->slug)
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('Bandingkan');

        $this->get('/rakit-pc')
            ->assertOk()
            ->assertSee('Simulasi Rakit PC')
            ->assertSee('Diagram Casing PC Interaktif')
            ->assertSee('Penilai Kelas Performa');
        $this->get('/servis')->assertOk()->assertSee('Layanan Servis');
    }

    public function test_marketplace_filters_and_empty_state_work(): void
    {
        Livewire::test(KatalogTokoPage::class)
            ->set('conditionFilter', 'minus_parts')
            ->assertSee('Gigabyte GA-H81M-DS2')
            ->set('search', 'KATAKUNCIYANGTIDAKADA999')
            ->assertSee('Belum ada barang yang sesuai pencarian Anda')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('conditionFilter', 'all');
    }

    public function test_pc_builder_preset_and_saving_share_code_work(): void
    {
        Livewire::test(RakitPcPage::class)
            ->assertSee('Menunggu Pilihan Part')
            ->call('applySmartTierPreset', 'budget')
            ->assertDontSee('Menunggu Pilihan Part')
            ->call('openSlotPicker', 'cpu')
            ->set('pickerTier', 'budget')
            ->call('closeSlotPicker')
            ->set('buildName', '')
            ->call('saveBuild')
            ->assertHasErrors(['buildName'])
            ->set('buildName', 'Rakitan Uji Pelanggan')
            ->set('customerName', 'Penguji Sistem')
            ->call('saveBuild')
            ->assertHasNoErrors();

        $this->assertTrue(PcBuild::query()->where('build_name', 'Rakitan Uji Pelanggan')->exists());
    }

    public function test_service_tracking_and_booking_submission_work(): void
    {
        Livewire::test(LayananServisPage::class)
            ->set('ticketInput', 'SRV-202611-0001')
            ->set('pinInput', '9999')
            ->call('lookupTicket')
            ->assertSee('Data tiket tidak ditemukan atau 4 digit terakhir nomor WhatsApp tidak sesuai')
            ->call('fillDemoTicket')
            ->assertSee('92°C')
            ->assertSee('67°C');

        Livewire::test(LayananServisPage::class)
            ->set('customerName', 'Rizky Pratama')
            ->set('customerPhone', '081355667788')
            ->set('deviceType', 'PC Rakitan Desktop')
            ->set('deviceBrandModel', 'Ryzen 5 5600 + RX 6600')
            ->set('visitType', 'walk_in')
            ->set('preferredDate', now()->addDay()->toDateString())
            ->set('complaintSummary', 'Ingin pembersihan debu rutin dan ganti pasta termal baru.')
            ->call('submitBooking')
            ->assertHasNoErrors();

        $this->assertTrue(
            ServiceTicket::query()->where('customer_phone', '081355667788')->exists()
        );
    }

    public function test_filament_admin_and_teknisi_panel_access_control(): void
    {
        $this->get('/admin/login')->assertOk();
        $this->get('/teknisi/login')->assertOk();

        $admin = User::query()->where('email', 'admin@tokoku.local')->firstOrFail();
        $tech = User::query()->where('email', 'teknisi@tokoku.local')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Pusat Kendali');
        $this->actingAs($admin)->get('/admin/papan-bengkel')->assertOk()->assertSee('Papan Antrean Bengkel');
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/products?activeTab=menipis')->assertOk();
        $this->actingAs($admin)->get('/admin/pc-catalog-parts')->assertOk();
        $this->actingAs($admin)->get('/admin/service-tickets')->assertOk();
        $this->actingAs($admin)->get('/admin/manage-store-settings')->assertOk();
        $this->actingAs($admin)->get('/teknisi')->assertOk()->assertSee('Papan Antrean Bengkel');

        $product = Product::query()->where('stock', '>', 0)->firstOrFail();
        $initialStock = $product->stock;
        Livewire::actingAs($admin)
            ->test(\App\PanelAdmin\Halaman\BerandaAdminPage::class)
            ->call('adjustProductStock', $product->id, 2)
            ->call('setTicketFilter', 'ready');
        $this->assertSame($initialStock + 2, $product->fresh()->stock);

        $this->flushSession();
        $this->actingAs($tech)->get('/teknisi')->assertOk()->assertSee('Papan Antrean Bengkel');
        $this->actingAs($tech)->get('/teknisi/service-tickets')->assertOk();
        $this->actingAs($tech)->get('/admin')->assertForbidden();

        $unassigned = ServiceTicket::query()->where('ticket_number', 'SRV-202611-0002')->firstOrFail();
        Livewire::actingAs($tech)
            ->test(\App\PanelTeknisi\Halaman\PapanBengkelPage::class)
            ->call('claimTicket', $unassigned->id)
            ->call('openQuickWorkbench', $unassigned->id)
            ->set('editTempBefore', 89)
            ->set('editTempAfter', 64)
            ->set('editDiagnosisNotes', 'Slot RAM dibersihkan dan unit kembali tampil.')
            ->call('saveQuickWorkbench');

        $unassigned->refresh();
        $this->assertSame('diagnosing', $unassigned->status);
        $this->assertSame($tech->id, $unassigned->technician_id);
        $this->assertSame(64, $unassigned->temp_after_c);
    }

    public function test_livewire_http_update_endpoint_resolves_public_and_auth_components_without_419(): void
    {
        $routes = [
            ['url' => '/', 'updates' => ['categorySlug' => 'vga-gpu'], 'calls' => []],
            ['url' => '/servis', 'updates' => [], 'calls' => [['path' => '', 'method' => 'switchTab', 'params' => ['tracking']]]],
            ['url' => '/rakit-pc', 'updates' => [], 'calls' => [['path' => '', 'method' => 'openSlotPicker', 'params' => ['cpu']]]],
            ['url' => '/admin/login', 'updates' => [], 'calls' => [['path' => '', 'method' => 'fillLocalDemoAccount', 'params' => []]]],
        ];

        foreach ($routes as $case) {
            app()->forgetInstance(\Filament\Livewire\ValidatePanelOrigin::class);
            $page = $this->get($case['url']);
            $page->assertOk();

            $html = $page->getContent();
            $csrf = preg_match('/(?:data-csrf|name="csrf-token"\s+content)="([^"]+)"/', $html, $csrfMatch) === 1
                ? $csrfMatch[1]
                : csrf_token();
            $this->assertNotEmpty($csrf, "Missing CSRF token on {$case['url']}");
            $this->assertSame(1, preg_match('/wire:snapshot="([^"]+)"/', $html, $snapMatch), "Missing wire:snapshot on {$case['url']}");

            $snapshot = html_entity_decode($snapMatch[1], ENT_QUOTES, 'UTF-8');

            $update = $this->withHeaders([
                'X-Livewire' => '1',
                'X-CSRF-TOKEN' => $csrf,
            ])->postJson('/livewire/update', [
                '_token' => $csrf,
                'components' => [[
                    'snapshot' => $snapshot,
                    'updates' => $case['updates'],
                    'calls' => $case['calls'],
                ]],
            ]);

            $update->assertOk();
            $this->assertArrayHasKey('components', $update->json(), "Unexpected Livewire payload on {$case['url']}");
        }
    }
}
