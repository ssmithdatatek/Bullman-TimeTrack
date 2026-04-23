<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimesheetTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timesheet', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable(true)->default(null);
            $table->date('from_date');
            $table->date('to_date');
            $table->integer('emp_number');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('pay_type_name');
            // $table->decimal('regular_hours', 8, 2);
            // $table->decimal('ot1_hours', 8, 2);
            // $table->decimal('paid_hours', 8, 2);
            // $table->decimal('unpaid_hours', 8, 2);
            $table->string('regular_hours')->default(0.00);
            $table->string('ot1_hours')->default(0.00);
            $table->string('paid_hours')->default(0.00);
            $table->string('unpaid_hours')->default(0.00);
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
        Schema::dropIfExists('timesheet');
    }
}
