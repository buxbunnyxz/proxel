<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->text('media_path')->nullable()->change();
        });

        Schema::table('commercial_service_requests', function (Blueprint $table) {
            $table->text('media_path')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->string('media_path')->nullable()->change();
        });

        Schema::table('commercial_service_requests', function (Blueprint $table) {
            $table->string('media_path')->nullable()->change();
        });
    }
};
