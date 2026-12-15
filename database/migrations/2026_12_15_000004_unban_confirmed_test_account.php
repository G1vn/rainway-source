<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UnbanConfirmedTestAccount extends Migration
{
    /**
     * Restore access for the confirmed test account only.
     *
     * @return void
     */
    public function up()
    {
        DB::table('users')
            ->where('name', 'testetstesttetstesttets')
            ->update(['status' => 1]);
    }

    /**
     * Do not re-ban the account when rolling back.
     *
     * @return void
     */
    public function down()
    {
        // Intentionally left empty.
    }
}
