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
            // Hapus kolom lama
            $table->dropColumn('client_name');

            // Tambahkan kolom foreign key baru setelah user_id
            $table->foreignId('customer_id')->nullable()->after('user_id')
                ->constrained('customers')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Logika untuk mengembalikan perubahan jika diperlukan (rollback)
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
            $table->string('client_name')->nullable()->after('user_id');
        });
    }
};
