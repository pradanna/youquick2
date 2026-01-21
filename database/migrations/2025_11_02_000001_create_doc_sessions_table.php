<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('doc_sessions')) {
            Schema::create('doc_sessions', function (Blueprint $table) {
                // pakai string id agar bisa menerima id custom dari client (hx_....)
                $table->string('id')->primary();

                $table->string('file_name')->nullable();
                $table->string('page_range')->nullable();

                // stats & rows disimpan sebagai JSON
                $table->json('stats')->nullable();
                $table->json('rows')->nullable();

                // mirror fields utk kompatibilitas front-end helper
                $table->unsignedInteger('stats_rows')->default(0);
                $table->unsignedBigInteger('stats_duration_ms')->default(0);

                // persist layout
                $table->unsignedTinyInteger('left_count')->default(0);
                $table->unsignedTinyInteger('right_count')->default(0);
                $table->json('layout')->nullable();

                // versi/penanda lain
                $table->unsignedInteger('version')->default(1);

                // timestamps
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_sessions');
    }
};
