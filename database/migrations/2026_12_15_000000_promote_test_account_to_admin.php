<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class PromoteTestAccountToAdmin extends Migration
{
    /**
     * Grant administrator access to the single named test account.
     *
     * @return void
     */
    public function up()
    {
        $user = DB::table('users')
            ->select('id')
            ->where('name', 'testetstesttetstesttets')
            ->orderBy('id')
            ->first();

        if ($user) {
            DB::table('users')
                ->where('id', $user->id)
                ->update(['admin' => 1]);
        }
    }

    /**
     * Intentionally leave the account's role unchanged on rollback.
     *
     * @return void
     */
    public function down()
    {
        // No automatic demotion: the account's role may be managed later.
    }
}
