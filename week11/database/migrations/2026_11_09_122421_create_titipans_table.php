<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('titipans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategoris')
                ->onDelete('cascade');
            $table->string('nama_pemesan', 100);
            $table->string('nama_menu', 150);
            $table->integer('jumlah')->default(1);
            $table->integer('harga_satuan');
            $table->integer('ongkir_proporsional')->default(0);
            $table->integer('diskon_proporsional')->default(0);
            $table->enum('status_bayar', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titipans');
    }
};
