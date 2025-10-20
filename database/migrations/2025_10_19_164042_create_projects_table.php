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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('harga_jual_costumer');
            $table->date('start_date');
            $table->date('end_date');
            
            // Kolom yang dipertahankan dan ditambahkan
            $table->string('client_name')->nullable();
            $table->text('description')->nullable();
            $table->string('priority_status')->nullable();
            $table->string('categories')->nullable();
            $table->string('preview_image')->nullable();
            $table->json('attached_files')->nullable();

            // Kolom progress dan status yang akan dikontrol oleh To-Do List
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('status')->default('Not Started');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};