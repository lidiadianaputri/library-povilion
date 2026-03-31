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
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->boolean('notifikasi_peminjaman')->default(false)->after('status_peminjaman');
            $table->boolean('notifikasi_pengembalian')->default(false)->after('status_pengembalian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['notifikasi_peminjaman', 'notifikasi_pengembalian']);
        });
    }
};
