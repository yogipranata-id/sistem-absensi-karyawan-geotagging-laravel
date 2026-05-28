<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan peran/role (admin, karyawan)
            $table->string('role')->default('karyawan');
            // Menambahkan foreign key ke tabel divisi
            $table->foreignId('id_divisi')->nullable()->constrained(
                table: 'divisi',
                column: 'id_divisi'
            )->onDelete('set null');
            $table->text('alamat')->nullable();
            $table->string('no_telp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_divisi']);
            $table->dropColumn(['role', 'id_divisi', 'alamat', 'no_telp']);
        });
    }
};
