<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class PromoteAllExistingRainwayUsersToAdmins extends Migration
{
    /**
     * This owner-only test instance currently treats every existing account
     * as an owner, so grant admin access to all accounts present at deploy time.
     *
     * @return void
     */
    public function up()
    {
        DB::table('users')->update(['admin' => 1]);
    }

    /**
     * Do not automatically revoke administrator access on rollback.
     *
     * @return void
     */
    public function down()
    {
        // Intentionally left empty.
    }
}
