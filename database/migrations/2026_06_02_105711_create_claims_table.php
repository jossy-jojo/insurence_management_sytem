<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClaimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id('claim_id');
            $table->unsignedBigInteger('policy_id');
            $table->decimal('amount', 12, 2);
            $table->date('date');
            $table->string('status')->default('pending');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('policy_id')->references('policy_id')->on('policies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('claims');
    }
}
