<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Dans la méthode public function up(): void
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    // Clé étrangère vers la table products
    $table->foreignId('product_id')->constrained()->onDelete('cascade');
    $table->string('author_name'); // Nom du visiteur (non-authentifié)
    $table->text('content');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
