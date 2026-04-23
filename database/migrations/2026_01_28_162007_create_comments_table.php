<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // Seos postitusega
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();

            // KOmmentaari autor
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('comment');
            // Vaikimisi on kommentaar avalik no hidden
            $table->boolean('is_hidden')->default(false)->index();
            
            // Kasutaja IP (spämmi kontroll ja audit)
            $table->string('ip_address', 45)->nullable();
            
            $table->timestamps();

            $table->index(['post_id', 'created_at']);
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('comments');
    }
};
