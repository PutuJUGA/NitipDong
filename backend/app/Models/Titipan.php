<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Titipan extends Model
{
    use HasFactory;

    protected $table = 'titipans';

    protected $fillable = [
        'kategori_id',
        'nama_pemesan',
        'nama_menu',
        'jumlah',
        'harga_satuan',
        'ongkir_proporsional',
        'diskon_proporsional',
        'status_bayar',
        'catatan',
        'image',
    ];

    protected $appends = [
        'total_tagihan',
        'image_url',
        'slug',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'integer',
            'ongkir_proporsional' => 'integer',
            'diskon_proporsional' => 'integer',
        ];
    }

    /**
     * Relasi Eloquent ORM: Setiap titipan dimiliki oleh satu Kategori (N:1).
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Accessor: Menghitung total tagihan per pesanan.
     * Rumus: (harga_satuan * jumlah) + ongkir_proporsional - diskon_proporsional
     */
    public function getTotalTagihanAttribute(): int
    {
        $subtotal = $this->harga_satuan * $this->jumlah;
        $total = $subtotal + $this->ongkir_proporsional - $this->diskon_proporsional;

        return max(0, $total);
    }

    /**
     * Helper format Rupiah untuk nominal angka.
     */
    public static function formatRupiah(int $nominal): string
    {
        return 'Rp ' . number_format($nominal, 0, ',', '.');
    }

    public function getFormattedHargaSatuanAttribute(): string
    {
        return self::formatRupiah($this->harga_satuan);
    }

    public function getFormattedTotalTagihanAttribute(): string
    {
        return self::formatRupiah($this->total_tagihan);
    }

    public function isLunas(): bool
    {
        return $this->status_bayar === 'Lunas';
    }

    /**
     * Accessor: Menghasilkan URL publik file foto menu / bukti titipan dari disk public.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        return asset('storage/' . $this->image);
    }

    /**
     * Accessor: Menghasilkan slug URL yang SEO-friendly dari nama menu.
     * Contoh: "Ayam Geprek Sambal Korek" -> "ayam-geprek-sambal-korek"
     */
    public function getSlugAttribute(): string
    {
        return Str::slug($this->nama_menu) ?: 'menu-' . $this->id;
    }
}
