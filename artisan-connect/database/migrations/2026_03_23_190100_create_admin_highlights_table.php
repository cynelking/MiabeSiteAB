<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_highlights', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('highlightable');
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('media_url')->nullable();
            $table->string('cta_label')->nullable();
            $table->unsignedInteger('priority')->default(100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_highlights');
    }
};
