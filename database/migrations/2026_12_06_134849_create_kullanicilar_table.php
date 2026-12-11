<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kullanicilar', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ad_soyad', 100);
            $table->char('tc_no', 11)->unique();
            $table->string('eposta', 100)->unique();
            $table->string('telefon', 20)->nullable();
            $table->date('dogum_tarihi')->nullable();
            $table->string('sifre', 255);
            $table->string('rol', 10)->default('hasta');
            $table->timestamp('olusturma_zamani')->useCurrent();
            $table->timestamp('guncelleme_zamani')->useCurrent();
        });

        DB::statement("ALTER TABLE kullanicilar ADD CONSTRAINT kullanicilar_rol_check CHECK (rol IN ('hasta','doktor','admin'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('kullanicilar');
    }
};