<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->date('reservation_date')->nullable();
            $table->date('loan_date');
            $table->date('return_date')->nullable();
            $table->enum('status', ['Active', 'Returned']);
            $table->timestamps();

            $table->unique(['reservation_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('loans');
    }
};
