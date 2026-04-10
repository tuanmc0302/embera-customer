<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_widgets', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->string('component_key', 50);
            $table->string('title_override')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['locale', 'component_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_widgets');
    }
};
