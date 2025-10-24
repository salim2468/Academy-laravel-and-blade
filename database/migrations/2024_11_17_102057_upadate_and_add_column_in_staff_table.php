<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpadateAndAddColumnInStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            
            // Drop the foreign key first
            $table->dropForeign(['subject_id']);
            
            // Make the column nullable
            $table->foreignId('subject_id')->nullable()->change();

            // Re-add the foreign key with onDelete cascade
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            
            // add dob field
            $table->date('dob')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            // Drop the foreign key first
            $table->dropForeign(['subject_id']);
            
            // Make the column not nullable
            $table->foreignId('subject_id')->nullable(false)->change();

            // Re-add the foreign key with onDelete cascade
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            
            // drop dob column
            $table->dropColumn('dob');
        });
    }
}
