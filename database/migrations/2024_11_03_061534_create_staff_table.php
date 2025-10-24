<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->string('full_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('mobile_number')->nullable();
            $table->string('temporary_address');
            $table->string('permanent_address');

            $table->integer('employment_type');
            $table->string('job_role');
            $table->string('qualification');
            $table->date('joined_date')->nullable();
            $table->decimal('salary', 8, 2)->default(0.0);
            $table->integer('years_of_experience')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staff');
    }
}
