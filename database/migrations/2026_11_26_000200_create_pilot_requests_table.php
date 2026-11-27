<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pilot_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('phone', 80);
            $table->string('organization_type', 32)->default('school'); // school | home | investor
            $table->text('note')->nullable();
            $table->string('status', 24)->default('new'); // new | contacted | approved
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pilot_requests');
    }
};
