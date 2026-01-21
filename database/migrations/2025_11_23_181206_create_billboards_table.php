<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('billboards', function (Blueprint $table) {
            $table->id();
            $table->string('source_type')->default('form'); // form / ai
            $table->string('vendor_name')->nullable();
            $table->string('vendor_whatsapp')->nullable();

            $table->string('media_type')->nullable();
            $table->string('title')->nullable();
            $table->decimal('width_m', 8, 2)->nullable();
            $table->decimal('height_m', 8, 2)->nullable();
            $table->unsignedInteger('faces')->nullable();
            $table->string('orientation')->nullable();

            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->text('view_desc')->nullable();

            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('maps_link')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('billboards');
    }
};
