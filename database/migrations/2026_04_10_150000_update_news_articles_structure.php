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
            if (! Schema::hasColumn('news_articles', 'status')) {
                $table->boolean('status')->default(false)->after('content');
            }

            if (! Schema::hasColumn('news_articles', 'display_status')) {
                $table->boolean('display_status')->default(true)->after('status');
            }

            if (! Schema::hasColumn('news_articles', 'sort_order')) {
                $table->unsignedInteger('sort_order')->default(0)->after('display_status');
            }
        });

        if (Schema::hasColumn('news_articles', 'is_published')) {
            DB::table('news_articles')->update([
                'status' => DB::raw('is_published'),
            ]);
        }

    }

    public function down(): void
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $dropColumns = [];

            if (Schema::hasColumn('news_articles', 'status')) {
                $dropColumns[] = 'status';
            }

            if (Schema::hasColumn('news_articles', 'display_status')) {
                $dropColumns[] = 'display_status';
            }

            if (Schema::hasColumn('news_articles', 'sort_order')) {
                $dropColumns[] = 'sort_order';
            }

            if ($dropColumns !== []) {
                $table->dropColumn($dropColumns);
            }
        });
    }
};
