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
        Schema::table('projects', function (Blueprint $table) {
            // Tambahkan kolom foreign key baru
            $table->foreignId('product_id')->nullable()->after('id')
                ->constrained('products')
                ->onDelete('set null');

            // Hapus kolom nama_produk yang lama
            $table->dropColumn('nama_produk');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Logika untuk mengembalikan perubahan jika terjadi rollback
            $table->dropForeign(['product_id']);
            $table->dropColumn('product_id');
            $table->string('nama_produk')->after('id');
        });
    }
};
