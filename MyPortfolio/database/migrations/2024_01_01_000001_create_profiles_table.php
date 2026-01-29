<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->text('bio')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->string('profile_image')->nullable();
            $table->integer('projects_count')->default(0);
            $table->integer('clients_count')->default(0);
            $table->integer('certificates_count')->default(0);
            $table->string('experience_years')->default('1+');
            $table->boolean('is_freelance_available')->default(true);
            $table->string('resume_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
