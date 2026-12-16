<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('users', 'is_tester')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_tester')->default(false);
            });
        }

        if (! Schema::hasColumn('users', 'is_owner')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_owner')->default(false);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'is_tester')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_tester');
            });
        }

        if (Schema::hasColumn('users', 'is_owner')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_owner');
            });
        }
    }
};
