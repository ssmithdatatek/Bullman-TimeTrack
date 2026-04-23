<?php

namespace App\Console\Commands;

use App\Models\Job;
use App\Models\JobTimeTrackingDetails;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StopTimers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'timers:stop';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Stop timers for users based on their settings';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $usersWithSettings = Setting::whereNotNull('end_date')->first();
        if (isset($usersWithSettings->id)) {

            $current_time = strtotime(date('H:i'));
            $timeNow = date("Y-m-d H:i:s");
            $currentDate = date("Y-m-d");

            $end_time = strtotime($usersWithSettings->end_date);

            if ($current_time >= $end_time) {

                $endDateTime = $currentDate . " " . trim($usersWithSettings->end_date);
                $endDateTime = new \DateTime($endDateTime);
                $timeNow = $endDateTime->format("Y-m-d H:i:s");

                $entry = JobTimeTrackingDetails::where(['end_date' => NULL])
                    ->orderBy('id', 'DESC')
                    ->get();
                foreach ($entry as $is_exist) {

                    $time_diff = (strtotime($timeNow) - strtotime($is_exist->start_date));
                    $total_time = number_format($time_diff / 3600, 2, '.', '');

                    $updateArray = [
                        'end_date' => $timeNow,
                        'spent_time' => $total_time,
                    ];
                    JobTimeTrackingDetails::where('id', $is_exist->id)->update($updateArray);
                }
            }

            $this->info('Timers stopped successfully.');
        }
    }
}
