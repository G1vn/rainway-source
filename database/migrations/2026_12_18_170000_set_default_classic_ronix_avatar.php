<?php

return new class extends \Illuminate\Database\Migrations\Migration
{
    public function up(): void
    {
        \Illuminate\Support\Facades\Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->integer('Head')->default(1002)->change();
            $table->integer('Torso')->default(1012)->change();
            $table->integer('LeftArm')->default(1002)->change();
            $table->integer('RightArm')->default(1002)->change();
            $table->integer('LeftLeg')->default(305)->change();
            $table->integer('RightLeg')->default(305)->change();
        });

        \Illuminate\Support\Facades\DB::table('users')
            ->where('name', 'testetstetsttes')
            ->update([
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
        // Preserve users' current avatar settings on rollback.
    }
};
