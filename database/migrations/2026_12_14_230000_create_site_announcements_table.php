<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

class CreateSiteAnnouncementsTable extends Migration
{
    public function up()
    {
        Schema::create('site_announcements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('message', 240);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('site_announcements');
    }
}
