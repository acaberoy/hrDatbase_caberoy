
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->unsignedBigInteger('job_id');
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->unsignedBigInteger('department_id');
            $table->timestamps();

            $table->foreign('job_id')->references('job_id')->on('jobs');
            $table->foreign('manager_id')->references('employee_id')->on('employees');
            $table->foreign('department_id')->references('department_id')->on('departments');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
