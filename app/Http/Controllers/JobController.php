<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Machine;
use App\Models\Part;
use App\Models\Job;
use App\Models\JobTimeTrackingDetails;

class JobController extends Controller
{

    public function progressjob()
    {
        $active_main = 'job';
        $active_sub = 'job_progress';
        $total_time = '0 hrs 00 m';
        $diff = 0;

        /*$active_job = Job::where('user_id', Auth::user()->id)->where('active', 'Yes')->get();
        if (count($active_job) > 0) {
            $recorded_date = json_decode($active_job[0]->recorded_date);
            foreach ($recorded_date as $each_date)
                if (strtotime($each_date[1]))
                    $diff += (strtotime($each_date[1]) - strtotime($each_date[0]));

            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }
        }*/
        $active_job = JobTimeTrackingDetails::leftJoin('jobs as j', 'j.id', '=', 'job_time_tracking_details.job_id')
            ->select('job_time_tracking_details.*', 'j.active')
            ->orderBy('job_time_tracking_details.job_id', 'asc')
            ->where('job_time_tracking_details.user_id', Auth::user()->id)
            ->whereNull('job_time_tracking_details.end_date')
            ->where('j.active', 'Yes')
            ->get();
        $jobId = 0;
        if (count($active_job) > 0) {
            foreach ($active_job as $j) {
                if (isset($j->id)) {
                    if (isset($j->job_id) && $j->job_id != null) {
                        if ($jobId == 0) {
                            $jobId = $j->job_id;
                        }
                        if ($jobId == $j->job_id) {
                            if (($j->start_date != NULL) && ($j->end_date != NULL)) {
                                $diff += (strtotime($j->end_date) - strtotime($j->start_date));
                            }
                        }
                    }
                }
            }
            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }
        }

        // $jobs = Job::where('user_id', Auth::user()->id)->where('complete', 'No')->get();
        $jobs = Job::where('complete', 'No')->with('part')->orderBy('id', 'asc')->get();
        $machines = Machine::where('inactive', 'No')->orderBy('machinename', 'ASC')->get();

        return view('job.progress', compact('active_main', 'active_sub', 'jobs', 'machines', 'active_job', 'total_time'));
    }

    public function processjob()
    {
        $active_main = 'job';
        $active_sub = 'job_process';
        //default to last 7 days
        $end_date = date('Y-m-d');
        $start_date = date('Y-m-d', strtotime('-7 days'));
        $type_val = 'acitve';
        $filter_start_date = $start_date . " 00:00:00";
        $filter_end_date = $end_date . " 23:59:59";
        // $jobs = Job::where('complete', 'No')->get();
        $data = Job::with('user')->where('complete', 'No')->whereBetween('started_date', [$filter_start_date, $filter_end_date])->get();
        $jobs = [];
        $i = 0;
        if (isset($data[0])) {
            foreach ($data as $d) {
                $jobs[$i]['id'] = $d->id;
                $jobs[$i]['username'] = $d->user->name;
                $jobs[$i]['jobinfo'] = Job::formatWorkOrderPart($d->work_order_number, $d->part->partnumber) . '   ' . $d->part->description;
                $jobs[$i]['started_date'] = (isset($d->started_date) && $d->started_date != NULL) ? date('Y/m/d', strtotime($d->started_date)) : "";
                $jobs[$i]['completed_date'] = (isset($d->completed_date) && $d->completed_date != NULL) ? date('Y/m/d', strtotime($d->completed_date)) : "";
                $jobs[$i]['time_to_complete'] = number_format($d->time_to_complete, 2, '.', '');
                $jobs[$i]['notes'] = $d->notes;
                $jobs[$i]['active'] = $d->active;
                $i++;
            }
        }

        return view('job.process', compact('active_main', 'active_sub', 'jobs', 'start_date', 'end_date', 'type_val'));
    }

    public function startjob()
    {
        $active_main = 'job';
        $active_sub = 'start';
        $machines = Machine::where('inactive', 'No')->orderBy('machinename', 'ASC')->get();
        $parts = Part::where('inactive', 'No')->orderBy('partnumber', 'ASC')->get();

        return view('job.start', compact('active_main', 'active_sub', 'machines', 'parts'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'machinename' => 'required|string',
            'partnumber' => 'required',
            'work_order_suffix' => ['required', 'regex:/^\d{4,5}$/'],
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator);
        } else {
            $pos_space = strpos($request->partnumber, ' ');
            $partnumber = substr($request->partnumber, 0, $pos_space);
            $description = trim(substr($request->partnumber, $pos_space), ' ');

            $started_date = $update_date = date('Y-m-d H:i:s');
            $user_id = Auth::user()->id;

            // $existingJob = Job::where('partnumber_id', $partnumber)
            // ->whereNull('completed_date')
            // ->first();
            // dd($existingJob);
            $workOrderNumber = Job::WORK_ORDER_PREFIX . $request->work_order_suffix;

            $existingJob = Job::join('parts', 'jobs.partnumber_id', '=', 'parts.id')
                ->where('parts.partnumber', $partnumber)
                ->where('jobs.work_order_number', $workOrderNumber)
                ->whereNull('completed_date')
                ->select('jobs.*')
                ->first();

            // dd($existingJob);

            if ($existingJob) {
                // Show a message indicating that a job is already in progress for this part
                // return back()->with('message', 'A job for this part is already in progress.');
                Session::flash('message', 'A job for this part is already in progress.');
                return back();
            } else {

                // pause old job
                /* $current_active_job = Job::where('user_id', $user_id)->where('active', 'Yes')->first();
              if ($current_active_job) {
              $current_recorded_date = json_decode($current_active_job->recorded_date);
              $last_date = $current_recorded_date[count($current_recorded_date)-1];
              $last_date[1] = $update_date;
              $current_recorded_date[count($current_recorded_date)-1] = $last_date;

              $current_active_job->recorded_date = json_encode($current_recorded_date);
              $current_active_job->active = 'No';
              $current_active_job->save();
              } */

                // create new job.
                $active = 'Yes';
                $complete = 'No';
                /* $new_recorded_date = [
              [$started_date, null]
              ]; */
                $new_recorded_date = [];

                $part_info = Part::where('partnumber', $partnumber)->where('description', $description)->first();
                $partnumber_id = $part_info->id;

                Job::create([
                    'user_id' => $user_id,
                    'started_date' => $started_date,
                    // 'machine_id' => $request->machinename,
                    'partnumber_id' => $partnumber_id,
                    'work_order_number' => $workOrderNumber,
                    'active' => $active,
                    'complete' => $complete,
                    'recorded_date' => json_encode($new_recorded_date),
                ]);
            }

            /* $part = Part::find($partnumber_id);
            $part->inactive = 'Yes';
            $part->save();

            $machine = Machine::find($request->machinename);
            $machine->inactive = 'Yes';
            $machine->save(); */
        }
        //if from manage job
        if ($request->hidden_from != null && $request->hidden_from == "manage") {
            return redirect()->route('job.manage');
        } else {
            return redirect()->route('job.progress');
        }
    }

    public function update(Request $request)
    {
        $update_date = date('Y-m-d H:i:s');
        $info = Job::find($request->job);
        $recorded_date = isset($recorded_date) ? json_decode($info->recorded_date) : null;
        $user_id = Auth::user()->id;
        $diff = 0;

        if ($request->action == 'start' || $request->action == 'stop') {

            if ($request->action == 'start' && $request->action != 'stop') {

                // $validator = Validator::make($request->all(), [
                //     'machineId' => 'required',
                // ]);
                // if ($validator->fails()) {
                //     return back()->withErrors($validator);
                // } else {
                    // new record insert
                    JobTimeTrackingDetails::create([
                        'user_id' => $user_id,
                        'job_id' => $request->job,
                        'machine_id' => $request->machineId,
                        'start_date' => $update_date,
                        'end_date' => NULL,
                        'spent_time' => 0.00,
                    ]);
                // }
            } else {
                // update single record while end date is null
                $time_diff = 0;
                $is_exist = JobTimeTrackingDetails::where(['user_id' => $user_id, 'job_id' => $request->job, 'end_date' => NULL])
                    ->orderBy('id', 'DESC')
                    ->first();
                if ($is_exist) {

                    $time_diff = (strtotime($update_date) - strtotime($is_exist->start_date));
                    $total_time = number_format($time_diff / 3600, 2, '.', '');

                    $updateArray = [
                        'end_date' => $update_date,
                        'spent_time' => $total_time,
                        'notes' => $request->notes,
                    ];
                    JobTimeTrackingDetails::where('id', $is_exist->id)->update($updateArray);
                    //update job total time on stop time log every time
                    $job_total_time = 0;
                    $job_time_update = JobTimeTrackingDetails::where('job_id', $request->job)->sum('spent_time');
                    if (isset($job_time_update) && $job_time_update != null) {
                        $job_total_time = $job_time_update;
                    }
                    $info->time_to_complete = $job_total_time;
                    $info->save();
                }
            }
            $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->where('machine_id', $request->machineId)->get();
            $total_time = "0 hrs 0 m";
            if (isset($job[0])) {
                foreach ($job as $job_data) {
                    if (($job_data->start_date != NULL) && ($job_data->end_date != NULL)) {
                        $diff += (strtotime($job_data->end_date) - strtotime($job_data->start_date));
                    }
                }

                // total time
                $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

                if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                    $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
                }
            }
            if ($request->action == 'start' && $request->action != 'stop') {
                return json_encode(['hrs' => (int) floor($diff / 3600), 'm' => (int) (($diff / 3600 - floor($diff / 3600)) * 60)]);
            } else {
                return json_encode($total_time);
            }
        } else if ($request->action == 'select_job') {

            if($request->machineId == "" || !isset($request->machineId) || $request->machineId == NULL){

                $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->get();
            } else {
                $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->where('machine_id', $request->machineId)->get();
            }
            $total_time = "0 hrs 0 m";
            if (isset($job[0])) {
                foreach ($job as $job_data) {
                    if (($job_data->start_date != NULL) && ($job_data->end_date != NULL)) {
                        $diff += (strtotime($job_data->end_date) - strtotime($job_data->start_date));
                    }
                }

                // total time
                $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

                if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                    $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
                }
            }
            //timer button text
            $text = "start";
            $is_exist = JobTimeTrackingDetails::where(['user_id' => $user_id, 'job_id' => $request->job, 'end_date' => NULL])
                ->orderBy('id', 'DESC')
                ->first();
            if (isset($is_exist->id)) {
                $text = "stop";
            }
            return response()->json(['time' => $total_time, 'text' => $text, 'format' => ['hrs' => (int) floor($diff / 3600), 'm' => (int) (($diff / 3600 - floor($diff / 3600)) * 60)]]);
        } else if ($request->action == 'select_machine') {
            // $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->where('machine_id', $request->machineId)->get();
            if($request->machineId == "" || !isset($request->machineId) || $request->machineId == NULL){

                $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->get();
            } else {
                $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->where('machine_id', $request->machineId)->get();
            }
            $total_time = "0 hrs 0 m";
            if (isset($job[0])) {
                foreach ($job as $job_data) {
                    if (($job_data->start_date != NULL) && ($job_data->end_date != NULL)) {
                        $diff += (strtotime($job_data->end_date) - strtotime($job_data->start_date));
                    }
                }

                // total time
                $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

                if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                    $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
                }
            }
            //timer button text
            $text = "start";
            $is_exist = JobTimeTrackingDetails::where(['user_id' => $user_id, 'job_id' => $request->job, 'end_date' => NULL])
                ->orderBy('id', 'DESC')
                ->first();
            if (isset($is_exist->id)) {
                $text = "stop";
            }
            return response()->json(['time' => $total_time, 'text' => $text, 'format' => ['hrs' => (int) floor($diff / 3600), 'm' => (int) (($diff / 3600 - floor($diff / 3600)) * 60)]]);
        }

        if ($request->action == 'pause') {
            //dd($request->all());
            $last_date = $recorded_date[count($recorded_date) - 1];
            $last_date[1] = $update_date;
            $recorded_date[count($recorded_date) - 1] = $last_date;

            $info->recorded_date = json_encode($recorded_date);
            $info->active = 'No';
            $info->save();

            foreach ($recorded_date as $each_date)
                $diff += (strtotime($each_date[1]) - strtotime($each_date[0]));

            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }

            return json_encode($total_time);
        } else if ($request->action == 'select_item') {
            foreach ($recorded_date as $each_date)
                $diff += (strtotime($each_date[1]) - strtotime($each_date[0]));

            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }

            return json_encode($total_time);
        } else if ($request->action == 'continue') {
            foreach ($recorded_date as $each_date)
                $diff += (strtotime($each_date[1]) - strtotime($each_date[0]));

            array_push($recorded_date, [$update_date, null]);
            $info->recorded_date = json_encode($recorded_date);
            $info->active = 'Yes';
            $info->save();

            return json_encode(['hrs' => (int) floor($diff / 3600), 'm' => (int) (($diff / 3600 - floor($diff / 3600)) * 60)]);
        } else if ($request->action == 'start_job') {
            /*foreach ($recorded_date as $each_date)
                if (strtotime($each_date[1]))
                    $diff += (strtotime($each_date[1]) - strtotime($each_date[0]));*/
            $job = JobTimeTrackingDetails::where('job_id', $request->job)->where('user_id', $user_id)->where('machine_id', $request->machineId)->get();
            if (isset($job[0])) {
                foreach ($job as $job_data) {
                    if (($job_data->start_date != NULL) && ($job_data->end_date != NULL)) {
                        $diff += (strtotime($job_data->end_date) - strtotime($job_data->start_date));
                    }
                }
            }

            return json_encode(['hrs' => (int) floor($diff / 3600), 'm' => (int) (($diff / 3600 - floor($diff / 3600)) * 60)]);
        }

        return json_encode(true);
    }

    public function completejob($id)
    {
        $active_main = 'job';
        $active_sub = 'complete';

        $update_date = date('Y-m-d H:i:s');
        $job = Job::find($id);
        //$recorded_date = json_decode($job->recorded_date);
        $diff = 0;
        /* $last_date = $recorded_date[count($recorded_date) - 1];
          $last_date[1] = $update_date;
          $recorded_date[count($recorded_date) - 1] = $last_date;

          $job->recorded_date = json_encode($recorded_date);
          $job->save();

          foreach ($recorded_date as $each_date)
          $diff += strtotime($each_date[1]) - strtotime($each_date[0]);

          $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m'; */
        $jobDetails = JobTimeTrackingDetails::where('job_id', $id)->get();
        $total_time = "0 hrs 0 m";
        if (isset($jobDetails[0])) {
            foreach ($jobDetails as $job_data) {
                if (($job_data->start_date != NULL) && ($job_data->end_date != NULL)) {
                    $diff += (strtotime($job_data->end_date) - strtotime($job_data->start_date));
                }
            }

            // total time
            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }
        }

        return view('job.complete', compact('active_main', 'active_sub', 'job', 'total_time'));
    }

    public function savejob(Request $request)
    {
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'job' => 'required',
            'good' => 'required',
            'bad' => 'required',
            'notes' => 'sometimes'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        } else {

            $user_array = [];
            $jobDetails = JobTimeTrackingDetails::with('user')
                ->where(['job_id' => $request->job, 'end_date' => NULL])
                ->orderBy('id', 'DESC')
                ->get();

            if (count($jobDetails) > 0) {
                foreach ($jobDetails as $jd) {
                    if ((isset($jd->user)) && (isset($jd->user->name))) {
                        if (!in_array($jd->user->name, $user_array)) {
                            array_push($user_array, $jd->user->name);
                        }
                    }
                }
                $user_name = implode(", ", $user_array);
                return back()->withErrors(['job_error' => $user_name . " is already working on this job."]);
            }

            $job_time_tracking_details = JobTimeTrackingDetails::where('job_id', $request->job)->sum('spent_time');
            $job = Job::find($request->job);
            //$recorded_date = json_decode($job->recorded_date);
            $diff = 0;
            if (isset($job_time_tracking_details) && $job_time_tracking_details != NULL) {
                $diff = $job_time_tracking_details;
            }
            //foreach ($recorded_date as $each_date)
            //$diff += strtotime($each_date[1]) - strtotime($each_date[0]);
            //$total_time = number_format($diff / 3600, 2, '.', '');
            $total_time = $diff;
            $request->good > 0 ? $part_hr = number_format($total_time / $request->good, 3, '.', '') : $part_hr = 0;

            $job->qty_good = $request->good;
            $job->qty_bad = $request->bad;
            $job->time_to_complete = $total_time;
            $job->part_hr = $part_hr;
            if (!isset($request->notes) || $request->notes == "") {
                $job->notes = null;
            } else {
                $job->notes = $request->notes;
            }
            $job->active = 'No';
            $job->complete = 'Yes';
            $job->completed_date = date('Y-m-d H:i:s'); //job completed date
            $job->save();

            /* $part = Part::find($job->part->id);
            $part->inactive = "No";
            $part->save();

            $machine = Machine::find($job->machine->id);
            $machine->inactive = "No";
            $machine->save(); */
        }
        //if from manage job
        if ($request->hidden_complete != null && $request->hidden_complete == "manage") {
            return redirect()->route('job.manage');
        } else {
            return redirect()->route('job.progress');
        }
    }

    public function autocompleteSearch(Request $request)
    {
        $query = $request->get('query');
        $filterResult = [];
        // if ($query != null && $query != "") {
        $filterResult = Part::where('description', 'LIKE', '%' . $query . '%')->orWhere('partnumber', 'LIKE', '%' . $query . '%')->get();
        // }
        $dataModified = array();
        foreach ($filterResult as $data) {
            $dataModified[] = $data->partnumber . '       ' . $data->description;
        }

        return response()->json($dataModified);
    }

    public function managejob()
    {
        $active_main = 'job';
        $active_sub = 'job_manage';
        $total_time = '0 hrs 00 m';
        $diff = 0;

        $active_job = Job::where('active', 'Yes')->get();
        if (count($active_job) > 0) {
            $recorded_date = json_decode($active_job[0]->recorded_date);
            foreach ($recorded_date as $each_date)
                if (strtotime($each_date[1]))
                    $diff += (strtotime($each_date[1]) - strtotime($each_date[0]));

            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }
        }

        $jobs = Job::where('complete', 'No')->get();

        return view('job.manage', compact('active_main', 'active_sub', 'jobs', 'active_job', 'total_time'));
    }

    public function filterjob(Request $request)
    {
        $active_main = 'job';
        $active_sub = 'job_process';
        $from_date = date('Y-m-d H:i:s', strtotime($request->from_date . ' 00:00:00'));
        $to_date = date('Y-m-d H:i:s', strtotime($request->to_date . ' 23:59:59'));
        $option_type = $request->option_type;
        $data = Job::with('user')->whereBetween('started_date', [$from_date, $to_date]);
        if ($option_type == "active") {
            $data->where('complete', 'No');
        }
        $data = $data->get();
        $jobs = [];
        $i = 0;
        if (isset($data[0])) {
            foreach ($data as $d) {
                $jobs[$i]['id'] = $d->id;
                $jobs[$i]['username'] = $d->user->name;
                if (isset($d->part)) {
                    $jobs[$i]['jobinfo'] = Job::formatWorkOrderPart($d->work_order_number, $d->part->partnumber) . '    ' . $d->part->description;
                }else{
                    $jobs[$i]['jobinfo'] = "";
                }
                $jobs[$i]['started_date'] = (isset($d->started_date) && $d->started_date != NULL) ? date('Y/m/d', strtotime($d->started_date)) : "";
                $jobs[$i]['completed_date'] = (isset($d->completed_date) && $d->completed_date != NULL) ? date('Y/m/d', strtotime($d->completed_date)) : "";
                $jobs[$i]['time_to_complete'] = number_format($d->time_to_complete, 2, '.', '');
                $jobs[$i]['notes'] = $d->notes;
                $jobs[$i]['active'] = $d->active;
                $i++;
            }
        }

        return json_encode($jobs);
    }

    public function editjob($id)
    {
        $active_main = 'job';
        $active_sub = 'edit';

        $job = Job::find($id);
        $diff = 0;

        $jobDetails = JobTimeTrackingDetails::with('job')->where('job_id', $id)->get();

        $total_time = "0 hrs 0 m";
        if (isset($jobDetails[0])) {
            foreach ($jobDetails as $job_data) {
                if (($job_data->start_date != NULL) && ($job_data->end_date != NULL)) {
                    $diff += (strtotime($job_data->end_date) - strtotime($job_data->start_date));
                }
            }

            // total time
            $total_time = (int) floor($diff / 3600) . ' hrs ' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';

            if (($diff / 3600 - floor($diff / 3600)) * 60 < 10) {
                $total_time = (int) floor($diff / 3600) . ' hrs ' . '0' . (int) (($diff / 3600 - floor($diff / 3600)) * 60) . ' m';
            }
        }

        $job_details = JobTimeTrackingDetails::with('user')->where('job_id', $id)->get();
        $job_details = $job_details->map(function ($item) {
            $machine = Machine::find($item->machine_id);
            $item->machine_name = $machine ? $machine->machinename : '';
            return $item;
        });

        return view('job.edit', compact('active_main', 'active_sub', 'job', 'total_time', 'job_details'));
    }

    public function updatejob(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job' => 'required',
            'good' => 'required',
            'bad' => 'required',
            'notes' => 'sometimes'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        } else {
            $job = Job::find($request->job);
            $total_time = $job->time_to_complete;
            $request->good > 0 ? $part_hr = number_format($total_time / $request->good, 3, '.', '') : $part_hr = 0;
            $job->qty_good = $request->good;
            $job->qty_bad = $request->bad;
            $job->part_hr = $part_hr;
            if (!isset($request->notes) || $request->notes == "") {
                $job->notes = null;
            } else {
                $job->notes = $request->notes;
            }
            $job->save();
        }
        return redirect()->route('job.process');
    }

    public function updatejobdetail(Request $request)
    {
        $id = $request->id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $notesedit = $request->notes;
        $job_time_tracking_detail = JobTimeTrackingDetails::where('id', $id)->first();
        if (isset($job_time_tracking_detail->id)) {
            $job_time_tracking_detail->start_date = $start_date;
            $job_time_tracking_detail->end_date = $end_date;
            $job_time_tracking_detail->notes = $notesedit;
            $total_time = 0;
            $time_diff = (strtotime($job_time_tracking_detail->end_date) - strtotime($job_time_tracking_detail->start_date));
            $total_time = number_format($time_diff / 3600, 2, '.', '');
            $job_time_tracking_detail->spent_time = $total_time;
            $result = $job_time_tracking_detail->save();
            if (isset($result)) {
                $jobId = $job_time_tracking_detail->job_id;
                if (isset($jobId)) {
                    //update job total time on stop time log every time
                    $job_total_time = 0;
                    $job_time_update = JobTimeTrackingDetails::where('job_id', $jobId)->sum('spent_time');
                    if (isset($job_time_update) && $job_time_update != null) {
                        $job_total_time = $job_time_update;
                    }
                    $info = Job::where('id', $jobId)->first();
                    if (isset($info->id)) {
                        $info->time_to_complete = number_format($job_total_time, 2, '.', '');
                        $info->save();
                    }
                }
            }
        }
        return response()->json(["status" => "success", "message" => "Detail Updated Successfully."]);
    }

    public function deletejob(Request $request)
    {

        $job_details = JobTimeTrackingDetails::find($request->id);
        $job_id = $job_details->job_id;
        $job_details->delete();
        $job_total_time = 0;
        $job_time_update = JobTimeTrackingDetails::where('job_id', $job_id)->sum('spent_time');
        if (isset($job_time_update) && $job_time_update != null) {
            $job_total_time = $job_time_update;
        }
        $info = Job::where('id', $job_id)->first();
        $info->time_to_complete = $job_total_time;
        $info->save();
        return json_encode(true);
    }

    public function deletewholejob(Request $request)
    {
        $job_details = Job::find($request->id);
        $job_details->delete();
        return json_decode(true);
    }

    public function checkrecord(Request $request)
    {
        $id = $request->input('id');
        $hasRelatedRecords = JobTimeTrackingDetails::where('job_id', $id)->exists();

        return response()->json(['has_related_records' => $hasRelatedRecords]);
    }
}
