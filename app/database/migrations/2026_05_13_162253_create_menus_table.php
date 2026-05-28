<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('menus', function (Blueprint $table) {
        $table->id();

        $table->foreignId('category_id')
            ->constrained('categories')
            ->onDelete('cascade');

        $table->string('nama_menu');
        $table->text('deskripsi')->nullable();
        $table->decimal('harga', 10, 2);
        $table->string('gambar')->nullable();
        $table->enum('status', ['tersedia', 'habis'])->default('tersedia');

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('menus');
}
};
