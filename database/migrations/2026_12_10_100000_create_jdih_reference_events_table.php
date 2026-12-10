<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('jdih_reference_events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('dataset', 64);
            $table->string('record_key', 80);
            $table->unsignedInteger('revision');
            $table->string('action', 16);
            $table->longText('payload')->nullable();
            $table->string('actor_id', 100);
            $table->string('reason', 500);
            $table->timestamp('created_at');
            $table->unique(['dataset','record_key','revision'], 'jdih_event_revision_unique');
        });
    }
    public function down(): void { Schema::dropIfExists('jdih_reference_events'); }
};