<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('movie_category', function (Blueprint $table) {
            $table->id(); // Ini membuat kolom 'id' auto-increment
            $table->string('name'); // Kolom nama kategori
            $table->text('description')->nullable(); // Kolom deskripsi opsional
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('movie_category');
    }
};