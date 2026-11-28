<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('service_requests', 'request_kind')) {
                $table->string('request_kind', 20)->default('residential')->after('short_id');
            }

            if (!Schema::hasColumn('service_requests', 'warranty_under')) {
                $table->boolean('warranty_under')->default(false)->after('problem_desc');
            }

            if (!Schema::hasColumn('service_requests', 'warranty_until')) {
                $table->date('warranty_until')->nullable()->after('warranty_under');
            }

            if (!Schema::hasColumn('service_requests', 'dispatch')) {
                $table->string('dispatch')->nullable()->after('media_path');
            }

            if (!Schema::hasColumn('service_requests', 'payment_state')) {
                $table->string('payment_state')->nullable()->after('dispatch');
            }

            if (!Schema::hasColumn('service_requests', 'billed')) {
                $table->boolean('billed')->default(false)->after('payment_state');
            }
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            foreach (['billed', 'payment_state', 'dispatch', 'warranty_until', 'warranty_under', 'request_kind'] as $column) {
                if (Schema::hasColumn('service_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
