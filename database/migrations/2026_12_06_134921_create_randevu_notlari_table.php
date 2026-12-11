<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('randevu_notlari', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('randevu_id');
            $table->foreign('randevu_id')
                  ->references('id')->on('randevular')
                  ->restrictOnDelete();

            $table->text('not_metni');
            $table->timestamp('olusturma_zamani')->useCurrent();

            $table->index('randevu_id', 'idx_not_randevu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('randevu_notlari');
    }
};