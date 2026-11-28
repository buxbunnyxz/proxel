<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixServiceRequestShortIds extends Migration
{
    /**
     * Run the migrations.
     *
     * This updates any rows that were inserted with the temporary
     * placeholder '000' to a zero-padded value based on the row's id.
     */
    public function up()
    {
        DB::table('service_requests')
            ->where('short_id', '000')
            ->orderBy('id')
            ->eachById(function ($request) {
                DB::table('service_requests')
                    ->where('id', $request->id)
                    ->update(['short_id' => str_pad((string) $request->id, 3, '0', STR_PAD_LEFT)]);
            });
    }

    /**
     * Reverse the migrations.
     *
     * Reverting this change is potentially destructive; we provide a no-op
     * down migration to avoid accidentally collapsing distinct values back
     * to '000'. If you need a reversible operation, adjust this method.
     */
    public function down()
    {
        // intentionally left blank
    }
}
