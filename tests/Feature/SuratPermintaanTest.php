<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\SuratPermintaan;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Cabang;
use App\Models\Divisi;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SuratPermintaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);
    }

    /**
     * Test only authenticated users can access surat permintaan
     */
    public function test_only_authenticated_users_can_access_surat_permintaan(): void
    {
        $response = $this->get('/surat-permintaan');
        $response->assertRedirect('/login');
    }

    /**
     * Test authorized users can view surat permintaan list
     */
    public function test_authorized_users_can_view_surat_permintaan_list(): void
    {
        $this->loginAs('super_admin');
        
        $response = $this->get('/surat-permintaan');
        $response->assertStatus(200);
    }

    /**
     * Test users can create surat permintaan
     */
    public function test_users_can_create_surat_permintaan(): void
    {
        $this->loginAs('cabang');

        $divisi = Divisi::factory()->create();
        $cabang = Cabang::factory()->create(['divisi_id' => $divisi->id]);
        $kategori = Kategori::create([
            'kode_kategori' => 'KAT-TEST',
            'nama_kategori' => 'Kategori Test',
            'jenis' => 'atk',
            'is_active' => true,
        ]);
        $satuan = Satuan::create([
            'kode_satuan' => 'PCS',
            'nama_satuan' => 'Pieces',
        ]);
        $barang = Barang::create([
            'kode_barang' => 'BRG-TST-01',
            'nama_barang' => 'Barang Test',
            'jenis' => 'atk',
            'kategori_id' => $kategori->id,
            'satuan_id' => $satuan->id,
            'stok' => 100,
            'minimal_stok' => 10,
            'is_active' => true,
        ]);
        
        $response = $this->post('/surat-permintaan', [
            'cabang_id' => $cabang->id,
            'tanggal' => now()->format('Y-m-d'),
            'keperluan' => 'Test permintaan',
            'details' => [
                [
                    'barang_id' => $barang->id,
                    'qty_diminta' => 10,
                ]
            ]
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('surat_permintaans', [
            'keperluan' => 'Test permintaan',
        ]);
    }

    /**
     * Test kepala divisi can approve surat permintaan
     */
    public function test_kepala_divisi_can_approve_surat_permintaan(): void
    {
        $this->loginAs('kepala_cabang');
        
        $sp = SuratPermintaan::factory()->create([
            'status' => 'diajukan'
        ]);

        $response = $this->post("/surat-permintaan/{$sp->id}/approve-kepala-cabang");

        $response->assertRedirect();
        $sp->refresh();
        $this->assertEquals('disetujui_kepala_cabang', $sp->status);
    }
}
