<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('snmptraps', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('device_id')->nullable();
            $table->string('hostname');
            $table->string('ip', 45);
            $table->string('trap_oid')->default('');
            $table->longText('varbinds');
            $table->boolean('handled')->default(false);
            $table->dateTime('received_at');

            $table->index(['device_id', 'received_at']);
            $table->index('received_at');
            $table->index('trap_oid');
            $table->foreign('device_id')->references('device_id')->on('devices')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('snmptraps');
    }
};
