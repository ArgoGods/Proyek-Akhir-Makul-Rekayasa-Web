<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pelanggan;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    protected function withAuth()
    {
        return $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ]);
    }

    public function test_kategori_crud_operations()
    {
        $kategoriData = [
            'nama_kategori' => 'Elektronik'
        ];

        $response = $this->withAuth()->postJson('/api/kategori/create', $kategoriData);
        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'nama_kategori',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $response = $this->withAuth()->getJson('/api/kategori/read');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'nama_kategori',
                            'produks_count',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);

        $kategori = Kategori::first();
        $updateData = ['nama_kategori' => 'Komputer'];
        $response = $this->withAuth()->putJson("/api/kategori/update/{$kategori->id}", $updateData);
        $response->assertStatus(200);

        $response = $this->withAuth()->deleteJson("/api/kategori/delete/{$kategori->id}");
        $response->assertStatus(200);
    }

    public function test_produk_crud_operations()
    {
        $kategori = Kategori::factory()->create();
        
        $produkData = [
            'nama_produk' => 'Laptop',
            'harga' => 15000000,
            'stok' => 10,
            'kategori_id' => $kategori->id
        ];

        $response = $this->withAuth()->postJson('/api/produk/create', $produkData);
        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'nama_produk',
                        'harga',
                        'stok',
                        'kategori_id',
                        'kategori',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $response = $this->withAuth()->getJson('/api/produk/read');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'nama_produk',
                            'harga',
                            'stok',
                            'kategori_id',
                            'kategori',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);

        $produk = Produk::first();
        $updateData = ['nama_produk' => 'Gaming Laptop'];
        $response = $this->withAuth()->putJson("/api/produk/update/{$produk->id}", $updateData);
        $response->assertStatus(200);

        $response = $this->withAuth()->deleteJson("/api/produk/delete/{$produk->id}");
        $response->assertStatus(200);
    }

    public function test_pelanggan_crud_operations()
    {
        $pelangganData = [
            'nama_pelanggan' => 'John Doe',
            'email' => 'john@example.com',
            'alamat' => 'Jakarta, Indonesia'
        ];

        $response = $this->withAuth()->postJson('/api/pelanggan/create', $pelangganData);
        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'nama_pelanggan',
                        'email',
                        'alamat',
                        'created_at',
                        'updated_at'
                    ]
                ]);

        $response = $this->withAuth()->getJson('/api/pelanggan/read');
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        '*' => [
                            'id',
                            'nama_pelanggan',
                            'email',
                            'alamat',
                            'created_at',
                            'updated_at'
                        ]
                    ]
                ]);

        $pelanggan = Pelanggan::first();
        $updateData = ['nama_pelanggan' => 'Jane Doe'];
        $response = $this->withAuth()->putJson("/api/pelanggan/update/{$pelanggan->id}", $updateData);
        $response->assertStatus(200);

        $response = $this->withAuth()->deleteJson("/api/pelanggan/delete/{$pelanggan->id}");
        $response->assertStatus(200);
    }

    public function test_produk_kategori_relationship()
    {
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Elektronik']);
        $produk = Produk::factory()->create([
            'nama_produk' => 'Smartphone',
            'kategori_id' => $kategori->id
        ]);

        $response = $this->withAuth()->getJson('/api/produk/read');
        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertEquals('Elektronik', $data[0]['kategori']['nama_kategori']);
    }

    public function test_validation_errors()
    {
        $response = $this->withAuth()->postJson('/api/kategori/create', []);
        $response->assertStatus(422);

        $response = $this->withAuth()->postJson('/api/produk/create', []);
        $response->assertStatus(422);

        $response = $this->withAuth()->postJson('/api/pelanggan/create', []);
        $response->assertStatus(422);
    }

    public function test_unauthorized_access()
    {
        $response = $this->postJson('/api/kategori/create', ['nama_kategori' => 'Test']);
        $response->assertStatus(401);

        $response = $this->getJson('/api/produk/read');
        $response->assertStatus(401);
    }
}
