<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appliance_types', function (Blueprint $table) {
            $table->id();
            $table->string('name_fr', 191);
            $table->string('name_en', 191);
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed with the types that used to be hard coded in the form.
        $fr = trans('service.types', [], 'fr');
        $en = trans('service.types', [], 'en');
        $now = now();

        foreach (array_values($fr) as $i => $nameFr) {
            DB::table('appliance_types')->insert([
                'name_fr' => $nameFr,
                'name_en' => $en[$i] ?? $nameFr,
                'status' => true,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('appliance_types');
    }
};
