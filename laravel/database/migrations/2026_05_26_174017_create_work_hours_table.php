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
        Schema::create('work_hours', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('staff_id')->nullable();
            $table->foreign('staff_id')
                ->references('id')
                ->on('staff')
                ->onDelete('SET NULL');
            $table->addColumn('integer', 'weekday')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->time('slot_interval');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_hours');
    }
};
