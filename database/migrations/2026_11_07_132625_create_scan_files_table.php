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
        Schema::create('scan_files', function (Blueprint $table) {
            $table->id();

             $table->foreignId('scan_id')
              ->constrained('scans')
              ->cascadeOnDelete();

        $table->string('original_filename');

        $table->string('storage_path');

        $table->unsignedBigInteger('file_size');

        $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scan_files');
    }
};
