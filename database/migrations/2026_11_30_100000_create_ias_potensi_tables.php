<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('ias_potensi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('id_user')->constrained('users','id_user');
            $t->foreignId('id_kab_kota')->constrained('kab_kota','id_kab_kota');
            $t->foreignId('id_komoditas')->constrained('master_komoditas','id_komoditas');
            $t->decimal('jumlah',14,2);
            $t->string('satuan_data',100);
            $t->unsignedSmallInteger('tahun_data');
            $t->string('indikator',30);
            $t->string('sumber_data',255);
            $t->string('karakteristik',30);
            $t->timestamps();
            $t->unique(['id_kab_kota','id_komoditas','tahun_data','indikator','satuan_data'],'ias_potensi_unik');
        });
        Schema::create('ias_potensi_tujuan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('potensi_id')->constrained('ias_potensi')->cascadeOnDelete();
            $t->foreignId('id_kab_kota')->constrained('kab_kota','id_kab_kota');
            $t->json('rekomendasi');
            $t->timestamps();
            $t->unique(['potensi_id','id_kab_kota']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('ias_potensi_tujuan');
        Schema::dropIfExists('ias_potensi');
    }
};
