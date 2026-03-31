<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            if (!Schema::hasColumn('ulasan', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('ulasan', 'buku_id')) {
                $table->foreignId('buku_id')->nullable()->after('user_id')->constrained('buku')->onDelete('cascade');
            }
            if (!Schema::hasColumn('ulasan', 'rating')) {
                $table->integer('rating')->default(5)->after('buku_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            if (Schema::hasColumn('ulasan', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('ulasan', 'buku_id')) {
                $table->dropForeign(['buku_id']);
                $table->dropColumn('buku_id');
            }
            if (Schema::hasColumn('ulasan', 'rating')) {
                $table->dropColumn('rating');
            }
        });
    }
};
