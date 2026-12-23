<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Titipan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CorsAndApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function createAuthenticatedHeaders(): array
    {
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-test@nitipdong.test',
            'password' => Hash::make('password123'),
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertOk()->assertJsonStructure(['access_token', 'token_type', 'user']);

        return [
            'Authorization' => 'Bearer ' . $loginResponse->json('access_token'),
            'Accept' => 'application/json',
        ];
    }

    public function test_cors_allows_configured_frontend_origins(): void
    {
        $this->withHeaders(['Origin' => 'http://localhost:5173'])
            ->getJson('/api/health')
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');

        $this->withHeaders([
            'Origin' => 'http://localhost:3000',
            'Access-Control-Request-Method' => 'POST',
            'Access-Control-Request-Headers' => 'Authorization, Content-Type',
        ])
            ->options('/api/titipans')
            ->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:3000');
    }

    public function test_cors_rejects_unlisted_origin(): void
    {
        $response = $this->withHeaders(['Origin' => 'https://untrusted.example.com'])
            ->getJson('/api/health')
            ->assertOk();

        $this->assertNull($response->headers->get('Access-Control-Allow-Origin'));
    }

    public function test_protected_endpoint_requires_jwt_token(): void
    {
        $this->getJson('/api/titipans')->assertUnauthorized();
    }

    public function test_full_crud_with_jwt_and_image_upload_lifecycle(): void
    {
        Storage::fake('public');

        $headers = $this->createAuthenticatedHeaders();
        $kategori = Kategori::create([
            'nama_kategori' => 'Makanan Berat',
            'deskripsi' => 'Menu nasi dan lauk.',
        ]);

        // 1. Validasi gagal tanpa file image (422)
        $this->withHeaders($headers)
            ->post('/api/titipans', [
                'kategori_id' => $kategori->id,
                'nama_pemesan' => 'Rizky',
                'nama_menu' => 'Soto Ayam',
                'jumlah' => 1,
                'harga_satuan' => 15000,
                'status_bayar' => 'Belum Lunas',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);

        // 2. CREATE dengan FormData + file gambar valid (201)
        $file1 = UploadedFile::fake()->create('soto-ayam.jpg', 120, 'image/jpeg');
        $createRes = $this->withHeaders($headers)
            ->post('/api/titipans', [
                'kategori_id' => $kategori->id,
                'nama_pemesan' => 'Rizky',
                'nama_menu' => 'Soto Ayam',
                'jumlah' => 2,
                'harga_satuan' => 15000,
                'ongkir_proporsional' => 2000,
                'diskon_proporsional' => 1000,
                'status_bayar' => 'Belum Lunas',
                'image' => $file1,
            ])
            ->assertCreated();

        $id = $createRes->json('data.id');
        $path1 = $createRes->json('data.image');
        $this->assertNotEmpty($path1);
        $this->assertNotEmpty($createRes->json('data.image_url'));
        Storage::disk('public')->assertExists($path1);

        // 3. GET daftar titipan (200)
        $this->withHeaders($headers)
            ->getJson('/api/titipans')
            ->assertOk()
            ->assertJsonFragment(['id' => $id, 'nama_menu' => 'Soto Ayam', 'total_tagihan' => 31000]);

        // 4. UPDATE JSON tanpa mengganti foto (CRUD lama tetap jalan)
        $this->withHeaders($headers)
            ->putJson("/api/titipans/{$id}", [
                'kategori_id' => $kategori->id,
                'nama_pemesan' => 'Rizky',
                'nama_menu' => 'Soto Ayam',
                'jumlah' => 2,
                'harga_satuan' => 15000,
                'ongkir_proporsional' => 2000,
                'diskon_proporsional' => 1000,
                'status_bayar' => 'Lunas',
            ])
            ->assertOk()
            ->assertJsonPath('data.status_bayar', 'Lunas')
            ->assertJsonPath('data.image', $path1);

        // 5. UPDATE dengan gambar baru via POST + _method=PUT (file lama terhapus)
        $file2 = UploadedFile::fake()->create('soto-baru.png', 150, 'image/png');
        $updateRes = $this->withHeaders($headers)
            ->post("/api/titipans/{$id}", [
                '_method' => 'PUT',
                'kategori_id' => $kategori->id,
                'nama_pemesan' => 'Rizky',
                'nama_menu' => 'Soto Ayam Spesial',
                'jumlah' => 2,
                'harga_satuan' => 18000,
                'status_bayar' => 'Lunas',
                'image' => $file2,
            ])
            ->assertOk();

        $path2 = $updateRes->json('data.image');
        $this->assertNotSame($path1, $path2);
        Storage::disk('public')->assertMissing($path1);
        Storage::disk('public')->assertExists($path2);

        // 6. DELETE (record & file fisik terhapus)
        $this->withHeaders($headers)
            ->deleteJson("/api/titipans/{$id}")
            ->assertOk();

        $this->assertNull(Titipan::find($id));
        Storage::disk('public')->assertMissing($path2);
    }
}
