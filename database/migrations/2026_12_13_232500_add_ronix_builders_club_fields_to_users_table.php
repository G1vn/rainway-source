<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRonixBuildersClubFieldsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('ronix_robux')->default(0);
            $table->string('ronix_builders_club')->nullable();
            $table->boolean('ronix_bc_bonus_claimed')->default(false);
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ronix_robux', 'ronix_builders_club', 'ronix_bc_bonus_claimed']);
        });
    }
}
