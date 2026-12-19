<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Classic R6 look: gray head and arms, blue torso and legs.
        Schema::table('users', function (Blueprint $table) {
            $table->integer('Head')->default(1002)->change();
            $table->integer('Torso')->default(1012)->change();
            $table->integer('LeftArm')->default(1002)->change();
            $table->integer('RightArm')->default(1002)->change();
            $table->integer('LeftLeg')->default(305)->change();
            $table->integer('RightLeg')->default(305)->change();
        });

        // Apply the same look to the owner's existing account only.
        DB::table('users')->where('name', 'testetstetsttes')->update([
            'Head' => 1002,
            'Torso' => 1012,
            'LeftArm' => 1002,
            'RightArm' => 1002,
            'LeftLeg' => 305,
            'RightLeg' => 305,
        ]);
    }

    public function down(): void
    {
        // Keep existing avatar choices; rollback does not overwrite user customization.
    }
};
