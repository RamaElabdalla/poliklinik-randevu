<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doktor_takvimleri', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('doktor_id');
            $table->foreign('doktor_id')
                  ->references('id')->on('doktorlar')
                  ->restrictOnDelete();

            $table->smallInteger('haftanin_gunu')->nullable();
            $table->time('baslangic_saati')->nullable();
            $table->time('bitis_saati')->nullable();
            $table->smallInteger('randevu_suresi_dk')->default(15);
            $table->date('izin_tarihi')->nullable();
            $table->boolean('izin_mi')->default(false);
        });

        DB::statement("ALTER TABLE doktor_takvimleri ADD CONSTRAINT takvim_gun_check CHECK (haftanin_gunu IS NULL OR haftanin_gunu BETWEEN 0 AND 6)");
    }

    public function down(): void
    {
        Schema::dropIfExists('doktor_takvimleri');
    }
};