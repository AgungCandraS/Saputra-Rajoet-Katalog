<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop tabel comments (fitur dihapus dari website)
        Schema::dropIfExists('comments');

        // Hapus semua data banner lama (akan dikelola melalui Manajemen Konten)
        DB::table('banners')->truncate();
    }

    public function down(): void
    {
        // Recreate comments table jika rollback diperlukan
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('body');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
        });
    }
};
