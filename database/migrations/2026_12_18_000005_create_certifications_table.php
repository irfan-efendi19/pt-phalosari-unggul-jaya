<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuer');
            $table->string('certificate_number');
            $table->date('issued_at')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_lifetime')->default(false);
            $table->text('scope')->nullable();
            $table->text('description')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('document_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
