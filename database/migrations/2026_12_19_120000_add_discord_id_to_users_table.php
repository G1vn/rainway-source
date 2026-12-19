<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscordIdToUsersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'discord_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('discord_id', 32)->nullable()->unique();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'discord_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['discord_id']);
                $table->dropColumn('discord_id');
            });
        }
    }
}
