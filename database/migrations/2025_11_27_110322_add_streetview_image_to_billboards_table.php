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
        Schema::table('billboards', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('billboards', 'sv_heading')) {
                $table->decimal('sv_heading', 8, 2)->nullable()->after('longitude');
            }
            if (!Schema::hasColumn('billboards', 'sv_pitch')) {
                $table->decimal('sv_pitch', 8, 2)->nullable()->after('sv_heading');
            }
            if (!Schema::hasColumn('billboards', 'sv_zoom')) {
                $table->decimal('sv_zoom', 3, 1)->nullable()->after('sv_pitch');
            }

            $table->string('streetview_image')->nullable()->after('sv_zoom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('billboards', function (Blueprint $table) {
            $table->dropColumn('streetview_image');
            // kalau tadi nambah sv_heading/pitch/zoom, di sini juga di-drop
            // $table->dropColumn(['sv_heading', 'sv_pitch', 'sv_zoom']);
        });
    }
};
