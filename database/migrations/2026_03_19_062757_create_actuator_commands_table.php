<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actuator_commands', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iot_device_id');
            $table->unsignedBigInteger('auto_rule_id')->nullable();
            $table->string('actuator_prefix', 50);
            $table->string('pin', 10)->nullable();
            $table->integer('val');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actuator_commands');
    }
};
