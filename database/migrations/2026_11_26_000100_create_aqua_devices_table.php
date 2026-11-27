<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aqua_devices', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name', 120);
            $table->string('location_type', 24)->default('school'); // school | home | lab
            $table->unsignedTinyInteger('water_level')->default(78);
            $table->unsignedTinyInteger('filter_efficiency')->default(94);
            $table->string('pipe_status', 20)->default('stable'); // stable | leak
            $table->string('ultrasonic_status', 24)->default('sinovda');
            $table->string('moisture_status', 24)->default('faol');
            $table->string('filter_module_status', 24)->default('tayyor');
            $table->string('wifi_status', 24)->default('ulangan');
            $table->unsignedInteger('reclaimed_liters')->default(14850);
            $table->date('last_filter_changed_at')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aqua_devices');
    }
};
