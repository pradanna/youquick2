<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('billboards', function (Blueprint $table) {
            // sesuaikan posisi "after" dengan struktur tabel kamu
            $table->float('arrow_angle')->nullable()->after('longitude');
            $table->double('arrow_start_lat', 12, 8)->nullable()->after('arrow_angle');
            $table->double('arrow_start_lng', 12, 8)->nullable()->after('arrow_start_lat');
        });
    }

    public function down(): void
    {
        Schema::table('billboards', function (Blueprint $table) {
            $table->dropColumn(['arrow_angle', 'arrow_start_lat', 'arrow_start_lng']);
        });
    }
};
