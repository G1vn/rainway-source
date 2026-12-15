<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

class AddLimitedCatalogCopiesToShop extends Migration
{
    public function up()
    {
        Schema::table('shop', function (Blueprint $table) {
            $table->unsignedInteger('copies_total')->nullable();
            $table->unsignedInteger('copies_remaining')->nullable();
        });
    }

    public function down()
    {
        Schema::table('shop', function (Blueprint $table) {
            $table->dropColumn(['copies_total', 'copies_remaining']);
        });
    }
}
