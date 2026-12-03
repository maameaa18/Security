<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('homepage_contents', function (Blueprint $table) {
            $table->string('login_image_path')->nullable();
            $table->string('hero_background_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('homepage_contents', function (Blueprint $table) {
            $table->dropColumn('login_image_path');
            $table->dropColumn('hero_background_path');
        });
    }
};
