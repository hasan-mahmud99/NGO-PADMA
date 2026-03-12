<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add optional partner field to ongoing_project
        Schema::table('ongoing_project', function (Blueprint $table) {
            $table->string('partner')->nullable()->after('program_id');
        });

        // Make partners nullable in projects (archive) table
        Schema::table('projects', function (Blueprint $table) {
            $table->string('partners')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('ongoing_project', function (Blueprint $table) {
            $table->dropColumn('partner');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('partners')->nullable(false)->change();
        });
    }
};
