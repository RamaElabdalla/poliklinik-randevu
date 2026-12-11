<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doktorlar', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('kullanici_id')->unique();
            $table->foreign('kullanici_id')
                  ->references('id')->on('kullanicilar')
                  ->restrictOnDelete();

            $table->unsignedInteger('uzmanlik_id');
            $table->foreign('uzmanlik_id')
                  ->references('id')->on('uzmanliklar')
                  ->restrictOnDelete();

            $table->string('unvan', 30)->nullable();
            $table->string('oda_no', 10)->nullable();
            $table->string('telefon', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doktorlar');
    }
};