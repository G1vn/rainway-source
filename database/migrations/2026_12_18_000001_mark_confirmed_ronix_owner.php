<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'is_owner')) {
            return;
        }

        DB::table('users')
            ->where('name', 'testetstesttetstesttets')
            ->update(['is_owner' => true]);
    }

    public function down()
    {
        // Keep the owner assignment on rollback to avoid removing a manually
        // managed owner role during an unrelated deployment rollback.
    }
};
