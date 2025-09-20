<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meters', function (Blueprint $table) {
            $table->id();
            $table->string('account_number');
            $table->string('subscriber_name');
            $table->string('subscriber_number');
            $table->string('classic_meter');
            $table->string('new_smart_meter');
            $table->string('replaced_smart_meter');
            $table->string('date');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->text('note');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('meters');
    }
};
