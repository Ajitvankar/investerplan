<?php

use Illuminate\Auth\Events\Failed;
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
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->float('amount',8,2);
            $table->float('network_fees',8,2);
            $table->string('transaction_id',255);
            $table->enum('status',['Draft','Pending','Success','Completed','Failed','Withdraw']);
            $table->integer('locking_period')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->float('intrest_rate',8,2)->nullable();
            $table->float('intrest_earn',8,2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
