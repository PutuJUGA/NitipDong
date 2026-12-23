<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Titipan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_returns_valid_xml_with_titipan_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
        $response->assertSee(route('titipan.index'), false);
        $response->assertSee(route('titipan.list'), false);
    }

    public function test_titipan_index_has_seo_metadata_and_semantic_h1(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<title>Daftar Titipan Makanan &amp; Split Bill | NitipDong</title>', false);
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('<h1', false);
    }

    public function test_titipan_model_generates_seo_friendly_slug(): void
    {
        $kategori = Kategori::create([
            'nama_kategori' => 'Makanan Berat',
            'deskripsi' => 'Menu nasi dan lauk.',
        ]);

        $titipan = Titipan::create([
            'kategori_id' => $kategori->id,
            'nama_pemesan' => 'Syauqi',
            'nama_menu' => 'Ayam Geprek Sambal Korek + Es Teh',
            'jumlah' => 1,
            'harga_satuan' => 18000,
            'status_bayar' => 'Belum Lunas',
        ]);

        $this->assertSame('ayam-geprek-sambal-korek-es-teh', $titipan->slug);
        $this->assertArrayHasKey('slug', $titipan->toArray());
    }
}
