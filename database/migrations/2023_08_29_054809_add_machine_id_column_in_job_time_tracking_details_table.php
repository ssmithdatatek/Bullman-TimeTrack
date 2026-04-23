<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddMachineIdColumnInJobTimeTrackingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->integer('machine_id')->nullable(true)->default(null)->change();
        });

        Schema::table('job_time_tracking_details', function (Blueprint $table) {
            $table->integer('machine_id')->after('job_id')->nullable(true)->default(null);
        });

        DB::table('job_time_tracking_details')
        ->join('jobs', 'job_time_tracking_details.job_id', '=', 'jobs.id')
        ->update(['job_time_tracking_details.machine_id' => DB::raw('jobs.machine_id')]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('jobs', function (Blueprint $table) {
        //     $table->integer('machine_id')->change();
        // });

        Schema::table('job_time_tracking_details', function (Blueprint $table) {
            $table->dropColumn('machine_id');
        });

    }
}
