<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoked', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('file');
        });
    }

    public function down(): void
    {
        Schema::table('invoked', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
        });
    }
};
