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
       Schema::create('objects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('sparepart_id')->nullable();
            $table->uuid('tool_id')->nullable();

            $table->foreign('sparepart_id')->references('id')->on('spareparts')->restrictOnDelete();
            $table->foreign('tool_id')->references('id')->on('tools')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objects');
    }
};
