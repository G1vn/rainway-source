<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class PromoteRonixAccountToAdmin extends Migration
{
    /**
     * Promote only the existing account whose username is exactly "ronix".
     *
     * @return void
     */
    public function up()
    {
        DB::table('users')
            ->where('name', 'ronix')
            ->update(['admin' => 1]);
    }

    /**
     * Do not automatically remove the role during rollback.
     *
     * @return void
     */
    public function down()
    {
        // Intentionally left empty.
    }
}
