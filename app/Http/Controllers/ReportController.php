<?php



namespace App\Http\Controllers;



use App\Imports\TimesheetImport;

use Illuminate\Http\Request;

use App\Models\Job;

use App\Models\User;

use App\Models\Part;

use App\Models\Timesheet;

use App\Models\JobTimeTrackingDetails;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Maatwebsite\Excel\Facades\Excel;





class ReportController extends Controller

{



    public function employee()

    {

        $active_main = 'report';

        $active_sub = 'report_employee';

        $jobs = Job::where('complete', 'Yes')->where('qty_good', '!=', 0)->where('part_hr', '!=', 0)->get();

        $users = User::all();

        $datas = $each_items = [];

        $sub_count = 0;

        $sub_total = $total = array(

            'user' => array('name' => 'Subtotal/Avg'),

            'updated_at' => '',

            'machine' => array('machinename' => '', 'workcell' => ''),

            'part' => array('partnumber' => ''),

            'qty_good' => 0,

            'qty_bad' => 0,

            'time_to_complete' => 0,

            'part_hr' => 0

        );

        $total['user']['name'] = 'Total/Avg';



        foreach ($users as $user) {

            foreach ($jobs as $job) {

                if ($user->id == $job->user_id) {

                    $sub_total['time_to_complete'] += $job->time_to_complete;

                    $sub_total['part_hr'] += $job->part_hr;

                    $sub_total['qty_bad'] += $job->qty_bad;

                    $sub_total['qty_good'] += $job->qty_good;

                    array_push($datas, $job);

                }

            }

            if (count($datas) > 0) {

                if ($datas[count($datas) - 1]['user']['name'] != 'Subtotal/Avg') {

                    array_push($datas, $sub_total);

                }

            }

            $total['time_to_complete'] += $sub_total['time_to_complete'];

            $total['qty_bad'] += $sub_total['qty_bad'];

            $total['qty_good'] += $sub_total['qty_good'];



            $sub_total['time_to_complete'] = 0;

            $sub_total['part_hr'] = 0;

            $sub_total['qty_bad'] = 0;

            $sub_total['qty_good'] = 0;

        }



        foreach ($datas as $data) {

            if ($data['user']['name'] == 'Subtotal/Avg') {

                $sub_count++;

            }

        }



        if ($sub_count > 1) {

            $total['part_hr'] = number_format($total['time_to_complete'] / $total['qty_good'], 3);

            array_push($datas, $total);

        } else if ($sub_count == 1) {

            $temp = $datas[count($datas) - 1];

            unset($datas[count($datas) - 1]);

            $temp['user']['name'] = 'Total/Avg';

            $temp['part_hr'] = number_format($temp['time_to_complete'] / $temp['qty_good'], 3);

            array_push($datas, $temp);

        }



        return view('report.employee', compact('active_main', 'active_sub', 'datas'));

    }



    public function filteremployee(Request $request)

    {

        $active_main = 'report';

        $active_sub = 'report_employee';

        $from_date = date('Y-m-d H:i:s', strtotime($request->from_date . ' 00:00:00'));

        $to_date = date('Y-m-d H:i:s', strtotime($request->to_date . ' 23:59:59'));

        $results = Job::where('complete', 'Yes')->where('qty_good', '!=', 0)->where('part_hr', '!=', 0)->whereBetween('updated_at', [$from_date, $to_date])->get();

        foreach ($results as $result) {

            $result->employee = $result->user->name;

            $result->date = date('Y/m/d', strtotime($result->updated_at));

            $result->machinename = $result->machine->machinename;

            $result->workcell = $result->machine->workcell;

            $result->partnumber = Job::formatWorkOrderPart($result->work_order_number ?? null, $result->part->partnumber);

        }



        return json_encode($results);

    }



    public function partnumber()

    {

        $active_main = 'report';

        $active_sub = 'report_partnumber';

        // $jobs = Job::where('complete', 'Yes')->where('qty_good', '!=', 0)->where('part_hr', '!=', 0)->get();

        $parts = Part::all();

        $datas = $each_items = [];

        /* $sub_count = 0;

          $sub_total = $total = array(

          'id' => 0,

          'part' => array('partnumber' => 'Subtotal/Avg'),

          'updated_at' => '',

          'machine' =>  array('workcell' => ''),

          'user' =>  array('name' => ''),

          'qty_good' => 0,

          'qty_bad' => 0,

          'time_to_complete' => 0,

          'part_hr' => 0

          );

          $total['part']['partnumber'] = 'Total/Avg';



          foreach ($parts as $part) {

          foreach ($jobs as $job) {

          if ($part->id == $job->partnumber_id) {

          $sub_total['id'] += $job->partnumber_id;

          $sub_total['time_to_complete'] += $job->time_to_complete;

          $sub_total['part_hr'] += $job->part_hr;

          $sub_total['qty_bad'] += $job->qty_bad;

          $sub_total['qty_good'] += $job->qty_good;

          array_push($datas, $job);

          }

          }

          if (count($datas) > 0) {

          if ($datas[count($datas)-1]['part']['partnumber'] != 'Subtotal/Avg') {

          array_push($datas, $sub_total);

          }

          }

          $total['time_to_complete'] += $sub_total['time_to_complete'];

          $total['qty_bad'] += $sub_total['qty_bad'];

          $total['qty_good'] += $sub_total['qty_good'];



          $sub_total['time_to_complete'] = 0;

          $sub_total['part_hr'] = 0;

          $sub_total['qty_bad'] = 0;

          $sub_total['qty_good'] = 0;

          }



          foreach ($datas as $data) {

          if ($data['part']['partnumber'] == 'Subtotal/Avg') {

          $sub_count ++;

          }

          }



          if ($sub_count > 1) {

          $total['part_hr'] = number_format($total['time_to_complete'] / $total['qty_good'], 3);

          array_push($datas, $total);

          } else if ($sub_count == 1) {

          $temp = $datas[count($datas)-1];

          unset($datas[count($datas)-1]);

          $temp['part']['partnumber'] = 'Total/Avg';

          $temp['part_hr'] = number_format($temp['time_to_complete'] / $temp['qty_good'], 3);

          array_push($datas, $temp);

          } */

        //report changes

        /*$partData = Job::with('user', 'part', 'machine', 'job_track')

                ->where('complete', 'Yes')->where('qty_good', '!=', 0)

                ->where('part_hr', '!=', 0)

                ->orderBy('partnumber_id', 'asc')

                ->get();

        //formatpartnumer report

        $datas = $this->formatpartnumer($partData);*/ //default all records not to be displayed



        return view('report.partnumber', compact('active_main', 'active_sub', 'datas', 'parts'));

    }



    public function partnumberStandard()

    {

        $active_main = 'report';

        $active_sub = 'report_partnumberStandard';

        $parts = Part::all();

        $datas = $each_items = [];

        return view('report.partnumberStandard', compact('active_main', 'active_sub', 'datas', 'parts'));

    }



    public function filterpartnumber(Request $request)

    {

        $active_main = 'report';

        $active_sub = 'report_partnumber';

        $from_date = date('Y-m-d H:i:s', strtotime($request->from_date . ' 00:00:00'));

        $to_date = date('Y-m-d H:i:s', strtotime($request->to_date . ' 23:59:59'));

        $partnumber_id = $request->part_number;

        /* $results = Job::where('complete', 'Yes')->where('qty_good', '!=', 0)->where('part_hr', '!=', 0)->where('partnumber_id', $partnumber_id)->whereBetween('updated_at', [$from_date, $to_date])->get();

          foreach ($results as $result) {

          $result->employee = $result->user->name;

          $result->date = date('Y/m/d', strtotime($result->updated_at));

          $result->workcell = $result->machine->workcell;

          $result->partnumber = $result->part->partnumber;

          } */

        //report changes

        $results = Job::with('user', 'part', 'machine', 'job_track')

            ->where('complete', 'Yes')->where('qty_good', '!=', 0)

            ->where('part_hr', '!=', 0);

        if (isset($partnumber_id) && $partnumber_id != null && $partnumber_id != "") {

            $results->where('partnumber_id', $partnumber_id);

        }

        $results = $results->whereBetween('updated_at', [$from_date, $to_date])

            ->orderBy('partnumber_id', 'asc')

            ->get();

        //formatpartnumer report

        $results = $this->formatpartnumer($results);



        return json_encode($results);

    }



    public function filterpartnumberStandard(Request $request)

    {

        $active_main = 'report';

        $active_sub = 'report_partnumberStandard';

        $from_date = date('Y-m-d H:i:s', strtotime($request->from_date . ' 00:00:00'));

        $to_date = date('Y-m-d H:i:s', strtotime($request->to_date . ' 23:59:59'));

        $partnumber_id = $request->part_number;

        /* $results = Job::where('complete', 'Yes')->where('qty_good', '!=', 0)->where('part_hr', '!=', 0)->where('partnumber_id', $partnumber_id)->whereBetween('updated_at', [$from_date, $to_date])->get();

          foreach ($results as $result) {

          $result->employee = $result->user->name;

          $result->date = date('Y/m/d', strtotime($result->updated_at));

          $result->workcell = $result->machine->workcell;

          $result->partnumber = $result->part->partnumber;

          } */

        //report changes

        $results = Job::with('user', 'part', 'machine', 'job_track')

            ->where('complete', 'Yes')->where('qty_good', '!=', 0)

            ->where('part_hr', '!=', 0);

        if (isset($partnumber_id) && $partnumber_id != null && $partnumber_id != "") {

            $results->where('partnumber_id', $partnumber_id);

        }

        $results = $results->whereBetween('updated_at', [$from_date, $to_date])

            ->orderBy('partnumber_id', 'asc')

            ->get();

        //formatpartnumer report

        $results = $this->formatpartnumerStandard($results);



        return json_encode($results);

    }



    public function timesheet()

    {

        $active_main = 'report';

        $active_sub = 'report_timesheet';

        //$jobs = Job::where('complete', 'Yes')->get();

        $users = User::all();

        $datas = $each_items = [];

        /* $sub_count = 0;

          $sub_total = $total = array(

          'user' => array('name' => 'Subtotal/Avg'),

          'updated_at' => '',

          'part' =>  array('partnumber' => ''),

          'qty_good' => 0,

          'qty_bad' => 0,

          'time_to_complete' => 0,

          'part_hr' => 0

          );

          $total['user']['name'] = 'Total/Avg';



          foreach ($users as $user) {

          foreach ($jobs as $job) {

          if ($user->id == $job->user_id) {

          $sub_total['time_to_complete'] += $job->time_to_complete;

          $sub_total['part_hr'] += $job->part_hr;

          $sub_total['qty_bad'] += $job->qty_bad;

          $sub_total['qty_good'] += $job->qty_good;

          array_push($datas, $job);

          }

          }

          if (count($datas) > 0) {

          if ($datas[count($datas)-1]['user']['name'] != 'Subtotal/Avg') {

          array_push($datas, $sub_total);

          }

          }

          $total['time_to_complete'] += $sub_total['time_to_complete'];

          $total['qty_bad'] += $sub_total['qty_bad'];

          $total['qty_good'] += $sub_total['qty_good'];



          $sub_total['time_to_complete'] = 0;

          $sub_total['part_hr'] = 0;

          $sub_total['qty_bad'] = 0;

          $sub_total['qty_good'] = 0;

          }



          foreach ($datas as $data) {

          if ($data['user']['name'] == 'Subtotal/Avg') {

          $sub_count ++;

          }

          }



          if ($sub_count > 1) {

          $total['part_hr'] = number_format($total['time_to_complete'] / $total['qty_good'], 3);

          array_push($datas, $total);

          } else if ($sub_count == 1) {

          $temp = $datas[count($datas)-1];

          unset($datas[count($datas)-1]);

          $temp['user']['name'] = 'Total/Avg';

          $temp['part_hr'] = number_format($temp['time_to_complete'] / $temp['qty_good'], 3);

          array_push($datas, $temp);

          } */



        // timesheet report changes

        /*$timesheetData = JobTimeTrackingDetails::leftJoin('jobs', function ($join) {

                    $join->on('jobs.id', '=', 'job_time_tracking_details.job_id');

                })

                ->leftJoin('parts', function ($join) {

                    $join->on('parts.id', '=', 'jobs.partnumber_id');

                })

                ->leftJoin('users', function ($join) {

                    $join->on('users.id', '=', 'job_time_tracking_details.user_id');

                })

                ->select(DB::raw('job_time_tracking_details.user_id,job_time_tracking_details.job_id,sum(job_time_tracking_details.spent_time) as time_to_complete,date(job_time_tracking_details.start_date) as updated_at,jobs.partnumber_id,parts.partnumber,max(jobs.work_order_number) as work_order_number, users.name'))

                ->groupBy(DB::raw('Date(start_date),user_id,job_id'))

                // ->where('jobs.complete', 'Yes')

                ->orderBy('user_id', 'ASC')

                ->orderBy('updated_at', 'ASC')

                ->get();

        //dd($timesheetData);

        $datas = $this->formattimesheet($timesheetData);*/ //default all records not to be displayed

        if (!isset($datas) || $datas == null) {

            $datas = [];

        }

        return view('report.timesheet', compact('active_main', 'active_sub', 'datas', 'users'));

    }



    public function timesheetStandard()

    {

        $active_main = 'report';

        $active_sub = 'report_timesheetStandard';

        $users = User::all();

        $reportData = $each_items = [];

        if (!isset($reportData) || $reportData == null) {

            $datas = [];

        }

        return view('report.timesheetStandard', compact('active_main', 'active_sub', 'reportData', 'users'));

    }



    public function filtertimesheet(Request $request)

    {

        $active_main = 'report';

        $active_sub = 'report_timesheet';

        $from_date = date('Y-m-d H:i:s', strtotime($request->from_date . ' 00:00:00'));

        $to_date = date('Y-m-d H:i:s', strtotime($request->to_date . ' 23:59:59'));

        $employee = $request->employee;

        /*$results = Job::where('complete', 'Yes')->where('user_id', $employee)->whereBetween('updated_at', [$from_date, $to_date])->get();

        foreach ($results as $result) {

            $result->employee = $result->user->name;

            $result->date = date('Y/m/d', strtotime($result->updated_at));

            $result->partnumber = $result->part->partnumber;

        }*/



        // timesheet report changes

        $timesheetData = JobTimeTrackingDetails::leftJoin('jobs', function ($join) {

            $join->on('jobs.id', '=', 'job_time_tracking_details.job_id');

        })

            ->leftJoin('parts', function ($join) {

                $join->on('parts.id', '=', 'jobs.partnumber_id');

            })

            ->leftJoin('users', function ($join) {

                $join->on('users.id', '=', 'job_time_tracking_details.user_id');

            })

            ->select(DB::raw('job_time_tracking_details.user_id,job_time_tracking_details.job_id,sum(job_time_tracking_details.spent_time) as time_to_complete,date(job_time_tracking_details.start_date) as updated_at,jobs.partnumber_id,parts.partnumber,max(jobs.work_order_number) as work_order_number, users.name'))

            ->groupBy(DB::raw('Date(start_date),user_id,job_id'));

        // ->where('jobs.complete', 'Yes')

        if (isset($employee) && $employee != NULL) {

            $timesheetData->where('job_time_tracking_details.user_id', $employee);

        }

        $timesheetData = $timesheetData->whereBetween('job_time_tracking_details.start_date', [$from_date, $to_date])

            ->orderBy('user_id', 'ASC')

            ->orderBy('updated_at', 'ASC')

            ->get();

        //dd($timesheetData);

        $results = [];

        if (isset($timesheetData) && $timesheetData != null) {

            $results = $this->formattimesheet($timesheetData);

        }

        //as json encode is sent to frontend

        if ($results == "" || $results == null) {

            $results = "";

        }



        return json_encode($results);

    }







    public function uploadTimesheet(Request $request)

    {

        $from_date = date('Y-m-d H:i:s', strtotime($request->from_date . ' 00:00:00'));

        $to_date = date('Y-m-d H:i:s', strtotime($request->to_date . ' 23:59:59'));

        $matchedData = [];

        $unmatchedData = [];

        $request->validate([

            'file' => 'required|file|mimes:xlsx,csv',

        ]);

        $employeeData = [];

        $timeTrackData = [];



        if ($request->file('file')) {

            $file = $request->file('file');

            $importedData = Excel::toCollection(collect([]), $file);



            if ($importedData->count() > 0) {

                $userIdArr = [];

                $allRows = $importedData[1]->toArray();



                foreach ($allRows as $row) {

                    $itValue = $row[3];



                    if (strtolower(trim($itValue)) === 'work') {

                        $empNumber = trim($row[0]);

                        $fullName = trim($row[2] . ' ' . $row[1]);

                        $payType = $row[3];

                        $regularHours = $row[6];



                        if ($empNumber != "" || $fullName != "") {



                            $key = array_search($empNumber, array_column($employeeData, 'employee_number'));

                            if ($key !== false) {

                                $employeeData[$key]['hours_worked'] += $regularHours;

                            } else {

                                $userId = "";

                                $user = User::where('emp_number', $empNumber)

                                    ->orWhereRaw('TRIM(name) = ?', [$fullName])

                                    ->first();



                                if (isset($user->id)) {

                                    $userId = $user->id;

                                    array_push($userIdArr, $user->id);

                                }



                                $employeeData[] = [

                                    'employee_number' => $empNumber,

                                    'full_name' => $fullName,

                                    'pay_type_name' => $payType,

                                    'hours_worked' => $regularHours,

                                    'hours_tracked' => 0,

                                    'id' => $userId,

                                ];

                            }

                        }

                    }

                }

                $timesheetData = JobTimeTrackingDetails::whereIn('user_id', $userIdArr)

                    ->whereBetween('job_time_tracking_details.start_date', [$from_date, $to_date])

                    ->select(DB::raw('job_time_tracking_details.user_id,sum(job_time_tracking_details.spent_time) as hours_tracked'))

                    ->groupBy(DB::raw('user_id'))

                    ->orderBy('user_id', 'ASC')

                    ->get()

                    ->toArray();



                $reportData = [];

                $totalHrsTracked = 0;

                $totalHrsWorked = 0;

                $totalPercent = 0;



                foreach ($employeeData as $ed) {



                    $trackedHours = 0;

                    $info = "";

                    $percent = 0;



                    if ($ed['id'] !== "") {

                        $key = array_search($ed['id'], array_column($timesheetData, 'user_id'));

                        if ($key !== false) {

                            $trackedHours = $timesheetData[$key]['hours_tracked'];

                        }

                    } else {

                        $info = "Employee Not Found";

                    }



                    $percent = ($trackedHours / $ed['hours_worked']) * 100;



                    $percent = number_format($percent, 2, '.', '') . "%";



                    $reportData[] = [

                        'employee_number' => $ed['employee_number'],

                        'employee_name' => $ed['full_name'],

                        'hours_tracked' => number_format($trackedHours, 2, '.', ''),

                        'hours_worked' => number_format($ed['hours_worked'], 2, '.', ''),

                        'percent' => $percent,

                        'info' => $info

                    ];

                    $totalHrsTracked += $trackedHours;

                    $totalHrsWorked += $ed['hours_worked'];

                }

                $totalPercent = ($totalHrsTracked / $totalHrsWorked) * 100;

                $totalPercent = number_format($totalPercent, 2, '.', '') . "%";



                $reportData[] = [

                    'employee_number' => "",

                    'employee_name' => "Total",

                    'hours_tracked' => number_format($totalHrsTracked, 2, '.', ''),

                    'hours_worked' => number_format($totalHrsWorked, 2, '.', ''),

                    'percent' => $totalPercent,

                    'info' => ""

                ];



                return response()->json([

                    'success' => true,

                    'report' => $reportData

                ]);

            } else {

                return response()->json(['success' => false, 'message' => 'No data found in the uploaded file.']);

            }

        } else {

            return response()->json(['success' => false, 'message' => 'File upload failed.']);

        }

    }







    // public function uploadTimesheet(Request $request)

    // {

    //     $from_date = date('Y-m-d', strtotime($request->from_date));

    //     $to_date = date('Y-m-d', strtotime($request->to_date));

    //     $user_id = Auth::user()->id;

    //     $request->validate([

    //         'file' => 'required|file|mimes:xlsx,csv',

    //     ]);



    //     if ($request->file('file')) {

    //         $file = $request->file('file');

    //         $importedData = Excel::toCollection(collect([]), $file);



    //         if ($importedData->count() > 1) {

    //             $allRows = $importedData[1]->toArray();

    //             unset($allRows[0]);



    //             $existingTimesheets = Timesheet::where('from_date', $from_date)

    //                 ->where('to_date', $to_date)

    //                 ->get();



    //             foreach ($allRows as $row) {

    //                 $matchingTimesheet = $existingTimesheets->first(function($item) use ($row) {

    //                     return $item->emp_number == $row[0] && $item->pay_type_name == $row[3];

    //                 });





    //                 if ($matchingTimesheet) {

    //                     $matchingTimesheet->first_name = $row[2];

    //                     $matchingTimesheet->last_name = $row[1];

    //                     $matchingTimesheet->pay_type_name = $row[3];

    //                     $matchingTimesheet->regular_hours = $row[4];

    //                     $matchingTimesheet->ot1_hours = $row[5];

    //                     $matchingTimesheet->paid_hours = $row[6];

    //                     $matchingTimesheet->unpaid_hours = $row[7];



    //                     $matchingTimesheet->save();

    //                 } else {

    //                     $timesheet = new Timesheet();

    //                     $timesheet->user_id = $user_id;

    //                     $timesheet->from_date = $from_date;

    //                     $timesheet->to_date = $to_date;

    //                     $timesheet->emp_number = $row[0];

    //                     $timesheet->first_name = $row[2];

    //                     $timesheet->last_name = $row[1];

    //                     $timesheet->pay_type_name = $row[3];

    //                     $timesheet->regular_hours = $row[4];

    //                     $timesheet->ot1_hours = $row[5];

    //                     $timesheet->paid_hours = $row[6];

    //                     $timesheet->unpaid_hours = $row[7];



    //                     $timesheet->save();

    //                 }

    //             }



    //             return response()->json([

    //                 'success' => true,

    //                 'message' => 'Data uploaded successfully'

    //             ]);

    //         } else {

    //             return response()->json(['success' => false, 'message' => 'Required Sheet Not Found.']);

    //         }

    //     } else {

    //         return response()->json(['success' => false, 'message' => 'File upload failed.']);

    //     }

    // }



    public function formatpartnumer($partData)

    {

        $dataArr = [];

        $partArr = $each_items = [];

        $sub_count = 0;

        $sub_total = $total = array(

            'id' => 0,

            'part' => 'Subtotal/Avg',

            'updated_at' => '',

            'machine' => '',

            'user' => '',

            'qty_good' => 0,

            'qty_bad' => 0,

            'time_to_complete' => 0,

            'part_hr' => 0

        );

        $total['part'] = 'Total/Avg';

        if (isset($partData[0])) {

            $partId = 0;

            $jobId = 0;

            $i = 0;

            $j = 0;

            $k = 0;

            foreach ($partData as $pd) {

                if (isset($pd->part)) {

                    //part detail

                    if ($partId == 0 || $partId != $pd->part->id) {

                        $partId = $pd->part->id;

                        $partArr[$i]['id'] = $pd->part->id;

                        $partArr[$i]['partnumber'] = $pd->part->partnumber;

                        $i++;

                        $j = 0;

                    }

                    if (isset($pd->id)) {

                        //job detail

                        if ($jobId == 0 || $jobId != $pd->id) {

                            $jobId = $pd->id;

                            $partArr[$i - 1]['job'][$j]['id'] = $pd->id;

                            $partArr[$i - 1]['job'][$j]['employee'] = $pd->user->name;

                            if (isset($pd->completed_date) && $pd->completed_date != null) {

                                $partArr[$i - 1]['job'][$j]['updated_at'] = date('Y/m/d', strtotime($pd->completed_date));

                            } else {

                                $partArr[$i - 1]['job'][$j]['updated_at'] = "";

                            }

                            if (isset($pd->machine->workcell)) {

                                $partArr[$i - 1]['job'][$j]['workcell'] = $pd->machine->workcell;

                            } else {

                                $partArr[$i - 1]['job'][$j]['workcell'] = "";

                            }

                            $partArr[$i - 1]['job'][$j]['qty_good'] = $pd->qty_good;

                            $partArr[$i - 1]['job'][$j]['qty_bad'] = $pd->qty_bad;

                            $partArr[$i - 1]['job'][$j]['qty_good'] = $pd->qty_good;

                            $partArr[$i - 1]['job'][$j]['time_to_complete'] = $pd->time_to_complete;

                            $partArr[$i - 1]['job'][$j]['part_hr'] = $pd->part_hr;

                            $partArr[$i - 1]['job'][$j]['part_display'] = Job::formatWorkOrderPart($pd->work_order_number ?? null, $pd->part->partnumber);

                            $j++;

                            $k = 0;

                        }

                        //job tracking details

                        if (isset($pd->job_track)) {

                            $job_track_details = $pd->job_track;

                            if (isset($job_track_details[0])) {

                                foreach ($job_track_details as $jtd) {

                                    $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['job_track_id'] = $jtd->id;

                                    $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['job_id'] = $jtd->job_id;

                                    if (isset($jtd->start_date) && $jtd->start_date != null) {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['start_date'] = date('Y/m/d', strtotime($jtd->start_date));

                                    } else {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['start_date'] = "";

                                    }

                                    if (isset($jtd->end_date) && $jtd->end_date != null) {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['end_date'] = date('Y/m/d', strtotime($jtd->end_date));

                                    } else {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['end_date'] = "";

                                    }

                                    $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['time_to_complete'] = $jtd->spent_time;

                                    if (isset($jtd->user->name) && $jtd->user->name != null) {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['employee'] = $jtd->user->name;

                                    } else {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['employee'] = "";

                                    }

                                    $k++;

                                }

                            }

                        }

                    }

                }

            }

        }

        if (isset($partArr[0])) {

            foreach ($partArr as $pa) {

                $obj = [];

                $partId = $pa['id'];

                $partNo = $pa['partnumber'];

                //part jobs

                if (isset($pa['job'])) {

                    $jobArr = $pa['job'];

                    foreach ($jobArr as $ja) {

                        $obj['id'] = $ja['id'];

                        $obj['part'] = $ja['part_display'] ?? $partNo;

                        $obj['updated_at'] = $ja['updated_at'];

                        $obj['machine'] = $ja['workcell'];

                        $obj['user'] = $ja['employee'];

                        $obj['qty_good'] = $ja['qty_good'];

                        $obj['qty_bad'] = $ja['qty_bad'];

                        // $obj['time_to_complete'] = $ja['time_to_complete'];

                        $obj['time_to_complete'] = number_format($ja['time_to_complete'], 2, '.', '');

                        $obj['part_hr'] = number_format($ja['part_hr'], 3);

                        array_push($dataArr, $obj);

                        $sub_total['time_to_complete'] += $ja['time_to_complete'];

                        // $sub_total['part_hr'] = $sub_total['time_to_complete'] / $sub_total['qty_good'];

                        $sub_total['qty_bad'] += $ja['qty_bad'];

                        $sub_total['qty_good'] += $ja['qty_good'];

                        //job tracking details

                        if (isset($ja['job_track'])) {

                            $jobTrackArr = $ja['job_track'];

                            foreach ($jobTrackArr as $jta) {

                                $obj = [];

                                $obj['id'] = $jta['job_track_id'];

                                $obj['part'] = $ja['part_display'] ?? $partNo;

                                $obj['updated_at'] = $ja['updated_at'];

                                $obj['machine'] = $ja['workcell'];

                                $obj['user'] = $jta['employee'];

                                $obj['qty_good'] = "";

                                $obj['qty_bad'] = "";

                                // $obj['time_to_complete'] = $jta['time_to_complete'];

                                $obj['time_to_complete'] = number_format($jta['time_to_complete'], 2, '.', '');

                                $obj['part_hr'] = "";

                                array_push($dataArr, $obj);

                            }

                        }

                    }

                }

                $total['time_to_complete'] += $sub_total['time_to_complete'];

                $subTotal = $sub_total['time_to_complete'];

                $sub_total['time_to_complete'] = number_format($subTotal, 2, '.', '');

                $sub_total['part_hr'] = number_format($sub_total['time_to_complete'] / $sub_total['qty_good'], 3);

                array_push($dataArr, $sub_total);

                $sub_count++;

                $total['qty_bad'] += $sub_total['qty_bad'];

                $total['qty_good'] += $sub_total['qty_good'];



                $sub_total['time_to_complete'] = 0;

                $sub_total['part_hr'] = 0;

                $sub_total['qty_bad'] = 0;

                $sub_total['qty_good'] = 0;

            }

        }

        //number format

        $totalVal = $total['time_to_complete'];

        $total['time_to_complete'] = number_format($totalVal, 2, '.', '');

        $datas = $dataArr;

        if ($sub_count > 1) {

            $total['part_hr'] = number_format($total['time_to_complete'] / $total['qty_good'], 3);

            array_push($datas, $total);

        } else if ($sub_count == 1) {

            $temp = $datas[count($datas) - 1];

            // unset($datas[count($datas)-1]);

            array_splice($datas, count($datas) - 1, 1);

            $temp['part'] = 'Total/Avg';

            $temp['part_hr'] = number_format($temp['time_to_complete'] / $temp['qty_good'], 3);

            array_push($datas, $temp);

        }

        return $datas;

    }





    public function formatpartnumerStandard($partData)

    {

        $dataArr = [];

        $partArr = $each_items = [];

        $sub_count = 0;

        $sub_total = $total = array(

            'id' => 0,

            'part' => '',

            'updated_at' => '',

            'machine' => '',

            'user' => '',

            'qty_good' => 0,

            'qty_bad' => 0,

            'time_to_complete' => 0,

            'part_hr' => 0

        );

        $total['part'] = 'Total/Avg';

        if (isset($partData[0])) {

            $partId = 0;

            $jobId = 0;

            $i = 0;

            $j = 0;

            $k = 0;

            foreach ($partData as $pd) {

                if (isset($pd->part)) {

                    //part detail

                    if ($partId == 0 || $partId != $pd->part->id) {

                        $partId = $pd->part->id;

                        $partArr[$i]['id'] = $pd->part->id;

                        $partArr[$i]['partnumber'] = $pd->part->partnumber;

                        $i++;

                        $j = 0;

                    }

                    if (isset($pd->id)) {

                        //job detail

                        if ($jobId == 0 || $jobId != $pd->id) {

                            $jobId = $pd->id;

                            $partArr[$i - 1]['job'][$j]['id'] = $pd->id;

                            $partArr[$i - 1]['job'][$j]['employee'] = $pd->user->name;

                            if (isset($pd->completed_date) && $pd->completed_date != null) {

                                $partArr[$i - 1]['job'][$j]['updated_at'] = date('Y/m/d', strtotime($pd->completed_date));

                            } else {

                                $partArr[$i - 1]['job'][$j]['updated_at'] = "";

                            }

                            if (isset($pd->machine->workcell)) {

                                $partArr[$i - 1]['job'][$j]['workcell'] = $pd->machine->workcell;

                            } else {

                                $partArr[$i - 1]['job'][$j]['workcell'] = "";

                            }

                            $partArr[$i - 1]['job'][$j]['qty_good'] = $pd->qty_good;

                            $partArr[$i - 1]['job'][$j]['qty_bad'] = $pd->qty_bad;

                            $partArr[$i - 1]['job'][$j]['qty_good'] = $pd->qty_good;

                            $partArr[$i - 1]['job'][$j]['time_to_complete'] = $pd->time_to_complete;

                            $partArr[$i - 1]['job'][$j]['part_hr'] = $pd->part_hr;

                            $partArr[$i - 1]['job'][$j]['part_display'] = Job::formatWorkOrderPart($pd->work_order_number ?? null, $pd->part->partnumber);

                            $j++;

                            $k = 0;

                        }

                        //job tracking details

                        if (isset($pd->job_track)) {

                            $job_track_details = $pd->job_track;

                            if (isset($job_track_details[0])) {

                                foreach ($job_track_details as $jtd) {

                                    $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['job_track_id'] = $jtd->id;

                                    $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['job_id'] = $jtd->job_id;

                                    if (isset($jtd->start_date) && $jtd->start_date != null) {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['start_date'] = date('Y/m/d', strtotime($jtd->start_date));

                                    } else {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['start_date'] = "";

                                    }

                                    if (isset($jtd->end_date) && $jtd->end_date != null) {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['end_date'] = date('Y/m/d', strtotime($jtd->end_date));

                                    } else {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['end_date'] = "";

                                    }

                                    $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['time_to_complete'] = $jtd->spent_time;

                                    if (isset($jtd->user->name) && $jtd->user->name != null) {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['employee'] = $jtd->user->name;

                                    } else {

                                        $partArr[$i - 1]['job'][$j - 1]['job_track'][$k]['employee'] = "";

                                    }

                                    $k++;

                                }

                            }

                        }

                    }

                }

            }

        }

        if (isset($partArr[0])) {

            foreach ($partArr as $pa) {

                $obj = [];

                $partId = $pa['id'];

                $partNo = $pa['partnumber'];

                //part jobs

                if (isset($pa['job'])) {

                    $jobArr = $pa['job'];

                    foreach ($jobArr as $ja) {

                        // $obj['id'] = $ja['id'];

                        // $obj['part'] = $partNo;

                        // $obj['updated_at'] = $ja['updated_at'];

                        // $obj['machine'] = $ja['workcell'];

                        // $obj['user'] = $ja['employee'];

                        // $obj['qty_good'] = $ja['qty_good'];

                        // $obj['qty_bad'] = $ja['qty_bad'];

                        // // $obj['time_to_complete'] = $ja['time_to_complete'];

                        // $obj['time_to_complete'] = number_format($ja['time_to_complete'], 2, '.', '');

                        // $obj['part_hr'] = number_format($ja['part_hr'], 3);

                        // array_push($dataArr, $obj);

                        $sub_total['part'] = $partNo;

                        $sub_total['time_to_complete'] += $ja['time_to_complete'];

                        // $sub_total['part_hr'] += $ja['part_hr'];

                        $sub_total['qty_bad'] += $ja['qty_bad'];

                        $sub_total['qty_good'] += $ja['qty_good'];

                        //job tracking details

                        // if (isset($ja['job_track'])) {

                        //     $jobTrackArr = $ja['job_track'];

                        //     foreach ($jobTrackArr as $jta) {

                        //         $obj = [];

                        //         $obj['id'] = $jta['job_track_id'];

                        //         $obj['part'] = $partNo;

                        //         $obj['updated_at'] = $ja['updated_at'];

                        //         $obj['machine'] = $ja['workcell'];

                        //         $obj['user'] = $jta['employee'];

                        //         $obj['qty_good'] = "";

                        //         $obj['qty_bad'] = "";

                        //         // $obj['time_to_complete'] = $jta['time_to_complete'];

                        //         $obj['time_to_complete'] = number_format($jta['time_to_complete'],2,'.','');

                        //         $obj['part_hr'] = "";

                        //         array_push($dataArr, $obj);

                        //     }

                        // }

                    }

                }

                $total['time_to_complete'] += $sub_total['time_to_complete'];

                $subTotal = $sub_total['time_to_complete'];

                $sub_total['time_to_complete'] = number_format($subTotal, 2, '.', '');

                $sub_total['part_hr'] = number_format($sub_total['time_to_complete'] / $sub_total['qty_good'], 3);

                array_push($dataArr, $sub_total);

                $sub_count++;

                $total['qty_bad'] += $sub_total['qty_bad'];

                $total['qty_good'] += $sub_total['qty_good'];



                $sub_total['time_to_complete'] = 0;

                $sub_total['part_hr'] = 0;

                $sub_total['qty_bad'] = 0;

                $sub_total['qty_good'] = 0;

            }

        }

        //number format

        $totalVal = $total['time_to_complete'];

        $total['time_to_complete'] = number_format($totalVal, 2, '.', '');

        $datas = $dataArr;

        // if ($sub_count > 0) {

        //     $total['part_hr'] = number_format($total['time_to_complete'] / $total['qty_good'], 3);

        //     array_push($datas, $total);

        // } else if ($sub_count == 1) {

        //     $temp = $datas[count($datas) - 1];

        //     // unset($datas[count($datas)-1]);

        //     array_splice($datas, count($datas) - 1, 1);

        //     $temp['part'] = $partNo;

        //     $temp['part_hr'] = number_format($temp['time_to_complete'] / $temp['qty_good'], 3);

        //     array_push($datas, $temp);

        // }

        return $datas;

    }





    public function formattimesheet($timesheetData)

    {

        $dataArr = [];

        $userArr = $each_items = [];

        $sub_count = 0;

        $sub_total = $total = array(

            'id' => 0,

            'user' => 'Subtotal/Avg',

            'updated_at' => '',

            'partnumber' => '',

            'time_to_complete' => 0

        );

        $total['user'] = 'Total/Avg';

        if (isset($timesheetData[0])) {

            $userId = 0;

            $i = 0;

            $j = 0;

            foreach ($timesheetData as $td) {

                if (isset($td->user_id)) {

                    if ($userId == 0 || $userId != $td->user_id) {

                        $userId = $td->user_id;

                        $userArr[$i]['id'] = $userId;

                        $userArr[$i]['name'] = $td->name;

                        $i++;

                        $j = 0;

                    }





                    if (isset($td->updated_at)) {

                        $userArr[$i - 1]['details'][$j]['updated_at'] = date('Y/m/d', strtotime($td->updated_at));

                    } else {

                        $userArr[$i - 1]['details'][$j]['updated_at'] = "";

                    }

                    $userArr[$i - 1]['details'][$j]['time_to_complete'] = $td->time_to_complete;

                    $userArr[$i - 1]['details'][$j]['partnumber'] = Job::formatWorkOrderPart(isset($td->work_order_number) ? $td->work_order_number : null, $td->partnumber);

                    $j++;

                }

            }

            if (isset($userArr[0])) {

                foreach ($userArr as $us) {

                    $obj = [];

                    $userId = $us['id'];

                    $userName = $us['name'];

                    $detailArr = $us['details'];

                    if (isset($detailArr)) {

                        foreach ($detailArr as $detail) {

                            $obj = [];

                            $obj['id'] = $userId;

                            $obj['user'] = $userName;

                            $obj['updated_at'] = $detail['updated_at'];

                            // $obj['time_to_complete'] = $detail['time_to_complete'];

                            $obj['time_to_complete'] = number_format($detail['time_to_complete'], 2, '.', '');

                            $obj['partnumber'] = $detail['partnumber'];

                            array_push($dataArr, $obj);

                            $sub_total['time_to_complete'] += $detail['time_to_complete'];

                        }

                    }

                    $sub_count++;

                    $total['time_to_complete'] += $sub_total['time_to_complete'];

                    //number format

                    $subTotal = $sub_total['time_to_complete'];

                    $sub_total['time_to_complete'] = number_format($subTotal, 2, '.', '');

                    array_push($dataArr, $sub_total);

                    $sub_total['time_to_complete'] = 0;

                }

            }

            //number format

            $totalVal = $total['time_to_complete'];

            $total['time_to_complete'] = number_format($totalVal, 2, '.', '');

            $datas = $dataArr;

            if ($sub_count > 1) {

                array_push($datas, $total);

            } else if ($sub_count == 1) {

                $temp = $datas[count($datas) - 1];

                // unset($datas[count($datas)-1]);

                array_splice($datas, count($datas) - 1, 1);

                $temp['user'] = 'Total/Avg';

                array_push($datas, $temp);

            }

            return $datas;

        }

    }



    // public function filtertimesheetStandard(Request $request)

    // {

    //     $active_main = 'report';

    //     $active_sub = 'report_timesheetStandard';

    //     $from_date_standard = date('Y-m-d', strtotime($request->from_date_standard));

    //     $to_date_standard = date('Y-m-d', strtotime($request->to_date_standard));



    //     $from_date_timesheet = date('Y-m-d H:i:s', strtotime($request->from_date_standard . ' 00:00:00'));

    //     $to_date_timesheet = date('Y-m-d H:i:s', strtotime($request->to_date_standard . ' 23:59:59'));



    //     $uploaded_data = Timesheet::where('from_date', '>=', $from_date_standard)

    //         ->where('to_date', '<=', $to_date_standard)

    //         ->where('pay_type_')

    //         ->orderBy('emp_number')

    //         ->get();



    //     $grouped_data = $uploaded_data->groupBy(function ($item) {

    //         return $item->emp_number . '_' . $item->pay_type_name;

    //     });

    //     $standard_data = [];

    //     $userId = "";

    //     $userIdArr = [];

    //     foreach ($grouped_data as $group) {

    //         $emp_number = null;

    //         $work_hours = 0;

    //         foreach ($group as $item) {

    //             $emp_number = $item->emp_number;

    //             if (strtolower($item->pay_type_name) == 'work') {

    //                 $work_hours += $item->regular_hours;

    //             }

    //         }

    //         if (strtolower($item->pay_type_name) == 'work') {

    //             $standard_data[] = [

    //                 'user_id' => $item->user_id,

    //                 'emp_name' => $item->first_name . ' ' . $item->last_name,

    //                 'emp_number' => $emp_number,

    //                 'work_hours' => $work_hours,

    //             ];

    //         }

    //     }

    //     foreach ($standard_data as $index => $data) {

    //         if (isset($data['user_id']) && $data['user_id'] !== null) {

    //             $userId = $data['user_id'];

    //             array_push($userIdArr, $data['user_id']);

    //         }

    //     }

    //     $timesheetData = JobTimeTrackingDetails::whereIn('user_id', $userIdArr)

    //         ->whereBetween('job_time_tracking_details.start_date', [$from_date_timesheet, $to_date_timesheet])

    //         ->select(DB::raw('job_time_tracking_details.user_id,sum(job_time_tracking_details.spent_time) as hours_tracked'))

    //         ->groupBy(DB::raw('user_id'))

    //         ->orderBy('user_id', 'ASC')

    //         ->get()

    //         ->toArray();



    //     $final_data = [];



    //     foreach ($standard_data as $std_item) {

    //         $matched = false;



    //         foreach ($timesheetData as $ts_item) {

    //             if ($std_item['user_id'] == $ts_item['user_id']) {

    //                 $final_data[] = [

    //                     'user_id' => $std_item['user_id'],

    //                     'emp_name' => $std_item['emp_name'],

    //                     'emp_number' => $std_item['emp_number'],

    //                     'work_hours' => $std_item['work_hours'],

    //                     'hours_tracked' => $ts_item['hours_tracked'],

    //                 ];

    //                 $matched = true;

    //                 break;

    //             }

    //         }



    //         if (!$matched) {

    //             $final_data[] = [

    //                 'user_id' => $std_item['user_id'],

    //                 'emp_name' => $std_item['emp_name'],

    //                 'emp_number' => $std_item['emp_number'],

    //                 'work_hours' => $std_item['work_hours'],

    //                 'hours_tracked' => 0.00,

    //             ];

    //         }

    //     }



    //     dd($final_data);



    //     return response()->json(['standard_data' => $standard_data]);

    // }



    public function filtertimesheetStandard(Request $request)

    {

        $from_date_standard = date('Y-m-d', strtotime($request->from_date_standard));

        $to_date_standard = date('Y-m-d', strtotime($request->to_date_standard));



        $from_date_timesheet = date('Y-m-d H:i:s', strtotime($request->from_date_standard . ' 00:00:00'));

        $to_date_timesheet = date('Y-m-d H:i:s', strtotime($request->to_date_standard . ' 23:59:59'));



        $matchedData = [];

        $unmatchedData = [];

        $employeeData = [];

        $timeTrackData = [];



        $userIdArr = [];

        $allRows = Timesheet::where('from_date', '>=', $from_date_standard)

                ->where('to_date', '<=', $to_date_standard)

                ->where(strtolower('pay_type_name'), '=', 'work')

                ->orderBy('emp_number')

                ->get();





        foreach ($allRows as $row) {



                $empNumber = trim($row->emp_number);

                $fullName = trim($row->first_name . ' ' . $row->last_name);

                $payType = $row->pay_type_name;

                //$regularHours = $row->regular_hours;
                $regularHours = $row->paid_hours;



                if ($empNumber != "" || $fullName != "") {



                    $key = array_search($empNumber, array_column($employeeData, 'employee_number'));

                    if ($key !== false) {

                        $employeeData[$key]['hours_worked'] += $regularHours;

                    } else {

                        $userId = "";

                        //Employee number match

                        if (isset($row->emp_number) && $row->emp_number != null) {

                            $userId = trim($row->emp_number);

                            array_push($userIdArr,$userId);

                        }



                        $employeeData[] = [

                            'employee_number' => $empNumber,

                            'full_name' => $fullName,

                            'pay_type_name' => $payType,

                            'hours_worked' => $regularHours,

                            'hours_tracked' => 0,

                            'id' => $userId,

                        ];

                    }

                }



        }

        //Employee number match

        $timesheetData = JobTimeTrackingDetails::leftJoin('users','users.id','job_time_tracking_details.user_id')

            ->whereIn('users.emp_number', $userIdArr)

            ->whereBetween('job_time_tracking_details.start_date', [$from_date_timesheet, $to_date_timesheet])

            ->select(DB::raw('job_time_tracking_details.user_id,sum(job_time_tracking_details.spent_time) as hours_tracked,users.emp_number'))

            ->groupBy(DB::raw('user_id'))

            ->orderBy('user_id', 'ASC')

            ->get()

            ->toArray();



        $reportData = [];

        $totalHrsTracked = 0;

        $totalHrsWorked = 0;

        $totalPercent = 0;



        foreach ($employeeData as $ed) {



            $trackedHours = 0;

            $info = "";

            $percent = 0;



            //Employee number match

            $key = array_search($ed['id'], array_column($timesheetData, 'emp_number'));

            if ($key !== false) {

                $trackedHours = $timesheetData[$key]['hours_tracked'];

            }else{

                $info = "Employee Not Found";

            }



            $percent = ($trackedHours / $ed['hours_worked']) * 100;



            $percent = number_format($percent, 2, '.', '') . "%";



            $reportData[] = [

                'employee_number' => $ed['employee_number'],

                'employee_name' => $ed['full_name'],

                'hours_tracked' => number_format($trackedHours, 2, '.', ''),

                'hours_worked' => number_format($ed['hours_worked'], 2, '.', ''),

                'percent' => $percent,

                'info' => $info

            ];

            $totalHrsTracked += $trackedHours;

            $totalHrsWorked += $ed['hours_worked'];

        }

        //Division by zero error

        if ($totalHrsWorked != 0) {

            $totalPercent = ($totalHrsTracked / $totalHrsWorked) * 100;

            $totalPercent = number_format($totalPercent, 2, '.', '') . "%";

        }else{

            $totalPercent = number_format($totalPercent, 2, '.', '') . "%";

        }

	

		if (count($employeeData) > 0) {

			$reportData[] = [

				'employee_number' => "",

				'employee_name' => "Total",

				'hours_tracked' => number_format($totalHrsTracked, 2, '.', ''),

				'hours_worked' => number_format($totalHrsWorked, 2, '.', ''),

				'percent' => $totalPercent,

				'info' => ""

			];

		}

        return response()->json([

            'success' => true,

            'report' => $reportData

        ]);

    }

}

