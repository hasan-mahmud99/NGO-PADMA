<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Find Sazzad in team_members
        $sazzad = DB::table('team_members')
            ->where('name', 'LIKE', '%Sazzad%')
            ->first();

        if ($sazzad) {
            // Insert into executive_committee
            DB::table('executive_committee')->insert([
                'name' => $sazzad->name,
                'designation' => $sazzad->designation, // Assuming designation is also 'Executive' or similar
                'photo' => $sazzad->photo,
                'bio' => $sazzad->bio,
                'order' => $sazzad->order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Remove from team_members
            DB::table('team_members')->where('id', $sazzad->id)->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Find Sazzad in executive_committee
        $sazzad = DB::table('executive_committee')
            ->where('name', 'LIKE', '%Sazzad%')
            ->first();

        if ($sazzad) {
            // Insert back into team_members
            DB::table('team_members')->insert([
                'name' => $sazzad->name,
                'designation' => $sazzad->designation,
                'photo' => $sazzad->photo,
                'bio' => $sazzad->bio,
                'order' => $sazzad->order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Remove from executive_committee
            DB::table('executive_committee')->where('id', $sazzad->id)->delete();
        }
    }
};
