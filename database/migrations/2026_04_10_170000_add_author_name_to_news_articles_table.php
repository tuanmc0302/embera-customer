<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            if (! Schema::hasColumn('news_articles', 'author_name')) {
                $table->string('author_name')->nullable()->after('title');
            }
        });

        DB::table('news_articles')
            ->whereNull('author_name')
            ->update(['author_name' => 'Embera']);
    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            if (Schema::hasColumn('news_articles', 'author_name')) {
                $table->dropColumn('author_name');
            }
        });
    }
};
