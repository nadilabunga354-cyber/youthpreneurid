<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('layanan');          // ganti dari title
            $table->text('deskripsi');          // ganti dari body
            $table->integer('harga');           // kolom baru
            $table->string('foto')->nullable(); // kolom baru untuk foto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
