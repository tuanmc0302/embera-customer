<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('wp_shops')) {
            return;
        }

        Schema::create('wp_shops', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('shop_id', 64)->unique();
            $table->string('shop_name');
            $table->text('image_l')->nullable();
            $table->text('image_s')->nullable();
            $table->text('address')->nullable();
            $table->string('business_hours')->nullable();
            $table->decimal('lat', 12, 8)->nullable();
            $table->decimal('lng', 12, 8)->nullable();
            $table->string('currency', 16)->nullable();
            $table->decimal('deposit', 12, 2)->nullable();
            $table->string('shop_tel', 64)->nullable();
            $table->string('country_code', 16)->nullable();
            $table->boolean('available')->default(true);
            $table->boolean('open_all_day')->default(false);
            $table->boolean('close_all_day')->default(false);
            $table->decimal('distance', 12, 2)->nullable();
            $table->unsignedInteger('slots_on')->default(0);
            $table->unsignedInteger('slots_off')->default(0);
            $table->json('pricing_json')->nullable();
            $table->json('pricing_str')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('province')->nullable();
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wp_shops');
    }
};
