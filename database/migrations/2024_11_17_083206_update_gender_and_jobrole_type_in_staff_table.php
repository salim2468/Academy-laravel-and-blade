<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateGenderAndJobroleTypeInStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            // Use raw SQL to modify the `gender` ENUM column
            DB::statement("ALTER TABLE `staff` MODIFY `gender` ENUM('Male', 'Female') NOT NULL");
            
            // Use raw SQL to change `job_role` to integer
            DB::statement("ALTER TABLE `staff` MODIFY `job_role` INTEGER NOT NULL");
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
            // Revert the `gender` ENUM column
            DB::statement("ALTER TABLE `staff` MODIFY `gender` ENUM('male', 'female') NOT NULL");
            
            // Revert the `job_role` column to string
            DB::statement("ALTER TABLE `staff` MODIFY `job_role` VARCHAR(255) NOT NULL");
        });
    }
}
