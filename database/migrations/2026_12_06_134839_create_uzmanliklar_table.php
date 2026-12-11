<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uzmanliklar', function (Blueprint $table) {
            $table->increments('id');
            $table->string('uzmanlik_adi', 80)->unique();
            $table->text('aciklama')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uzmanliklar');
    }
};