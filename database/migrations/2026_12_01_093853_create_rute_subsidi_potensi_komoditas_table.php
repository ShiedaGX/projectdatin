<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rute_subsidi_potensi_komoditas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_rute_subsidi')
                ->constrained('rute_subsidi', 'id_rute_subsidi')
                ->restrictOnDelete();

            $table->foreignId('id_komoditas')
                ->constrained('master_komoditas', 'id_komoditas')
                ->restrictOnDelete();

            $table->foreignId('id_satuan_data')
                ->constrained('master_satuan_data', 'id_satuan_data')
                ->restrictOnDelete();

            $table->decimal('jumlah', 16, 2)->unsigned();
            $table->timestamps();

            $table->unique(
                ['id_rute_subsidi', 'id_komoditas'],
                'uq_rute_potensi_komoditas'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rute_subsidi_potensi_komoditas');
    }
};