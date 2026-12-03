<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('homepage_contents', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('PHP SECURITY, MADE CLEAR');
            $table->string('hero_title')->default('See the risk');
            $table->string('hero_accent')->default('before release.');
            $table->string('hero_body', 500)->default('SecureScope turns PHP source code into a practical security brief. Find vulnerabilities, understand the impact, and keep your team moving.');
            $table->string('primary_cta')->default('Start a scan');
            $table->string('secondary_cta')->default('Explore the workspace');
            $table->string('about_eyebrow')->default('A BETTER SECURITY LOOP');
            $table->string('about_title')->default('From first upload to final fix.');
            $table->string('about_body', 500)->default('A focused workflow for teams that want clear, useful security feedback without slowing down delivery.');
            $table->string('feature_one_title')->default('Actionable findings');
            $table->string('feature_one_body', 300)->default('Line-level context and fix guidance make every result useful to your team.');
            $table->string('feature_two_title')->default('One calm workspace');
            $table->string('feature_two_body', 300)->default('Keep scans, alerts, activity and finding history together as work progresses.');
            $table->string('feature_three_title')->default('Safe by design');
            $table->string('feature_three_body', 300)->default('Your uploads are stored privately and read as text. They are never executed.');
            $table->string('hero_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_contents');
    }
};
