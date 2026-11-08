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
        Schema::create('findings', function (Blueprint $table) {
            $table->id();
              $table->foreignId('scan_file_id')
              ->constrained('scan_files')
              ->cascadeOnDelete();

        $table->string('rule_id');
        $table->string('title');
        $table->string('severity');

        $table->unsignedInteger('line_number')->nullable();

        $table->text('description');
        $table->text('recommendation')->nullable();

        $table->string('status')->default('open');
           $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('findings');
    }
};
