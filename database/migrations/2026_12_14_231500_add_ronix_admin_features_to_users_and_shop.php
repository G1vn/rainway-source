<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRonixAdminFeaturesToUsersAndShop extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('ronix_verified')->default(false);
            $table->boolean('ronix_star_creator')->default(false);
        });

        Schema::table('shop', function (Blueprint $table) {
            $table->string('category', 40)->nullable();
            $table->unsignedInteger('old_price')->nullable();
            $table->boolean('limited')->default(false);
            $table->string('currency', 12)->default('rainbux');
        });
    }

    public function down()
    {
        Schema::table('shop', function (Blueprint $table) {
            $table->dropColumn(['category', 'old_price', 'limited', 'currency']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['ronix_verified', 'ronix_star_creator']);
        });
    }
}
