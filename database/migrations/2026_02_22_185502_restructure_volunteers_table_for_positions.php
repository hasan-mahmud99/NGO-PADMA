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
            // Drop previous columns
            $table->dropColumn(['name', 'email', 'mobile', 'address', 'description']);
            
            // Add position columns
            $table->string('position_name')->after('id');
            $table->text('description')->after('position_name');
            $table->enum('status', ['open', 'closed'])->default('open')->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('volunteers', function (Blueprint $table) {
            $table->dropColumn(['position_name', 'status']);
            
            // Restore old columns
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->text('address')->nullable();
        });
    }
};
