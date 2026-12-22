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
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('password')->nullable()->change();

            $table->string('auth_provider')->default('google')->after('id');
            $table->string('google_id')->nullable()->unique()->after('auth_provider');
            $table->string('nama_profil')->nullable()->after('email');
            $table->string('username')->nullable()->unique()->after('nama_profil');
            $table->string('lokasi_utama')->nullable()->after('username');
            $table->string('avatar_url')->nullable()->after('lokasi_utama');
            $table->string('tema')->default('light')->after('avatar_url');
            $table->string('bahasa')->default('id')->after('tema');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropUnique(['username']);
            $table->dropColumn([
                'auth_provider',
                'google_id',
                'nama_profil',
                'username',
                'lokasi_utama',
                'avatar_url',
                'tema',
                'bahasa',
            ]);
            $table->string('name')->nullable(false)->change();
            $table->string('password')->nullable(false)->change();
        });
    }
};