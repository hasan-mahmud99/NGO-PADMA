<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            if (!Schema::hasColumn('team_members', 'educational_qualification')) {
                $table->string('educational_qualification')->nullable()->after('designation');
            }
        });

        Schema::table('executive_committee', function (Blueprint $table) {
            if (!Schema::hasColumn('executive_committee', 'educational_qualification')) {
                $table->string('educational_qualification')->nullable()->after('designation');
            }
            if (!Schema::hasColumn('executive_committee', 'occupation')) {
                $table->string('occupation')->nullable()->after('educational_qualification');
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            if (Schema::hasColumn('team_members', 'educational_qualification')) {
                $table->dropColumn('educational_qualification');
            }
        });

        Schema::table('executive_committee', function (Blueprint $table) {
            if (Schema::hasColumn('executive_committee', 'occupation')) {
                $table->dropColumn('occupation');
            }
            if (Schema::hasColumn('executive_committee', 'educational_qualification')) {
                $table->dropColumn('educational_qualification');
            }
        });
    }
};