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
        Schema::table('volunteers', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['title', 'requirements', 'location', 'status']);
            
            // Add new columns
            $table->string('name')->after('id');
            $table->string('email')->nullable()->after('name');
            $table->string('mobile')->nullable()->after('email');
            $table->text('address')->nullable()->after('mobile');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('volunteers', function (Blueprint $table) {
            // Restore old columns
            $table->string('title');
            $table->text('requirements')->nullable();
            $table->string('location')->nullable();
            $table->enum('status', ['open', 'closed'])->default('open');
            
            // Drop new columns
            $table->dropColumn(['name', 'email', 'mobile', 'address']);
        });
    }
};
