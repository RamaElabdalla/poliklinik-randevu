<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('randevular', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('hasta_id');
            $table->foreign('hasta_id')
                  ->references('id')->on('kullanicilar')
                  ->restrictOnDelete();

            $table->unsignedInteger('doktor_id');
            $table->foreign('doktor_id')
                  ->references('id')->on('doktorlar')
                  ->restrictOnDelete();

            $table->date('randevu_tarihi');
            $table->time('randevu_saati');
            $table->string('durum', 15)->default('beklemede');
            $table->timestamp('olusturma_zamani')->useCurrent();
            $table->timestamp('guncelleme_zamani')->useCurrent();

            $table->index('hasta_id', 'idx_randevu_hasta');
            $table->index(['doktor_id', 'randevu_tarihi'], 'idx_randevu_doktor_tarih');
        });

        DB::statement("ALTER TABLE randevular ADD CONSTRAINT randevu_durum_check CHECK (durum IN ('beklemede','onaylandi','tamamlandi','iptal'))");

        // Kismi unique index: iptal edilenler haric ayni doktor, tarih, saat tekrar alinamaz
        DB::statement("CREATE UNIQUE INDEX randevu_cakisma_engel ON randevular (doktor_id, randevu_tarihi, randevu_saati) WHERE durum <> 'iptal'");
    }

    public function down(): void
    {
        Schema::dropIfExists('randevular');
    }
};