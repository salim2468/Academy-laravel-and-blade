<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('fullName');
            $table->string('gender');
            $table->string('mobileNumber');
            // $table->string('email');
            $table->string('temporaryAddress');
            $table->string('permanentAddress');

            $table->string('parentName');
            $table->string('parentMobileNumber');
            
            $table->integer('grade')->default(11);
            $table->string('faculty');
            $table->string('shift');
            $table->string('code');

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
        Schema::dropIfExists('students');
    }
}
