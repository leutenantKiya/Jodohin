<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // (a) Perluas enum sambil tetap nullable agar data lama tidak gagal validasi.
        Schema::table('profiles', function (Blueprint $table) {
            $table->enum('pref_gender', ['male', 'female', 'all'])->nullable()->change();
        });

        // (b) Konversi nilai NULL lama menjadi 'all'.
        DB::table('profiles')
            ->whereNull('pref_gender')
            ->update(['pref_gender' => 'all']);

        // (c) Jadikan NOT NULL dengan default 'all'.
        Schema::table('profiles', function (Blueprint $table) {
            $table->enum('pref_gender', ['male', 'female', 'all'])->default('all')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // (a) Kembalikan menjadi nullable dan hapus default terlebih dahulu.
        Schema::table('profiles', function (Blueprint $table) {
            $table->enum('pref_gender', ['male', 'female', 'all'])->nullable()->default(null)->change();
        });

        // (b) Ubah nilai 'all' menjadi NULL sebelum enum dipersempit.
        DB::table('profiles')
            ->where('pref_gender', 'all')
            ->update(['pref_gender' => null]);

        // (c) Kembalikan enum seperti skema awal.
        Schema::table('profiles', function (Blueprint $table) {
            $table->enum('pref_gender', ['male', 'female'])->nullable()->default(null)->change();
        });
    }
};
