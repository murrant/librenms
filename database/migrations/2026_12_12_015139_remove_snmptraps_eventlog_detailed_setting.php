<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // the varbinds are stored in the snmptraps table
        DB::table('config')->where('config_name', 'snmptraps.eventlog_detailed')->delete();
    }

    public function down(): void
    {
        //
    }
};
