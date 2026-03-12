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
        // Add images column to latest_news table
        Schema::table('latest_news', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
        });

        // Add images column to ongoing_project table
        Schema::table('ongoing_project', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('latest_news', function (Blueprint $table) {
            $table->dropColumn('images');
        });

        Schema::table('ongoing_project', function (Blueprint $table) {
            $table->dropColumn('images');
        });
    }
};
