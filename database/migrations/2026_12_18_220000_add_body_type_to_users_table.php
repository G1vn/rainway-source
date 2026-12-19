<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'body_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('body_type', 12)->default('man');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'body_type')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('body_type');
            });
        }
    }
};
