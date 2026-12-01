<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rute_subsidi_potensi_sektor', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_rute_subsidi');
            $table->unsignedBigInteger('id_sektor');

            $table->timestamps();

            $table->unique(
                ['id_rute_subsidi', 'id_sektor'],
                'uq_rute_potensi_sektor'
            );

            $table->foreign('id_rute_subsidi')
                ->references('id_rute_subsidi')
                ->on('rute_subsidi')
                ->cascadeOnDelete();

            $table->foreign('id_sektor')
                ->references('id_sektor')
                ->on('master_sektor')
                ->restrictOnDelete();
        });

        DB::statement("
            INSERT INTO rute_subsidi_potensi_sektor
                (id_rute_subsidi, id_sektor, created_at, updated_at)
            SELECT DISTINCT p.id_rute_subsidi, k.id_sektor, NOW(), NOW()
            FROM rute_subsidi_potensi_komoditas p
            INNER JOIN master_komoditas k
                ON k.id_komoditas = p.id_komoditas
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('rute_subsidi_potensi_sektor');
    }
};