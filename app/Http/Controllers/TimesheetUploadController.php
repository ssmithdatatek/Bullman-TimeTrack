<?php

namespace App\Http\Controllers;

use App\Models\Timesheet;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class TimesheetUploadController extends Controller
{
    public function upload()
    {
        $active_main = 'upload_timesheet';
        $active_sub = 'upload_timesheet_sub';
        $users = User::all();
        $employeeData = $each_items = [];
        if (!isset($employeeData) || $employeeData == null) {
            $datas = [];
        }
        return view('upload.timesheet', compact('active_main', 'active_sub', 'employeeData', 'users'));
    }

    // public function searchTimesheet(Request $request)
    // {
    //     $from_date = date('Y-m-d', strtotime($request->from_date));
    //     $to_date = date('Y-m-d', strtotime($request->to_date));
    //     $searched_data = Timesheet::where('from_date', '>=', $from_date)
    //         ->where('to_date', '<=', $to_date)
    //         ->orderBy('created_at', 'DESC')
    //         ->get();
    //         $employeeData[] = [
    //             'from_date' => $from_date,
    //             'to_date' => $to_date,
    //             'emp_number' => $searched_data->emp_number,
    //             'last_name' => $row[1],
    //             'first_name' => $row[2],
    //             'pay_type_name' => $row[3],
    //             'regular_hours' => number_format($row[4], 2, '.', ''),
    //             'ot1_hours' => number_format($row[5], 2, '.', ''),
    //             'paid_hours' => number_format($row[6], 2, '.', ''),
    //             'unpaid_hours' => number_format($row[7], 2, '.', ''),
    //         ];

    //     return response()->json(['searched_data' => $employeeData]);
    // }
    public function searchTimesheet(Request $request)
{
    $from_date = date('Y-m-d', strtotime($request->from_date));
    $to_date = date('Y-m-d', strtotime($request->to_date));
    $searched_data = Timesheet::where('from_date', '>=', $from_date)
        ->where('to_date', '<=', $to_date)
        ->orderBy('created_at', 'DESC')
        ->get();

    $employeeData = [];

    foreach ($searched_data as $row) {
        $employeeData[] = [
            'from_date' => $row->from_date,
            'to_date' => $row->to_date,
            'emp_number' => $row->emp_number,
            'last_name' => $row->last_name,
            'first_name' => $row->first_name,
            'pay_type_name' => $row->pay_type_name,
            'regular_hours' => number_format($row->regular_hours, 2, '.', ''),
            'ot1_hours' => number_format($row->ot1_hours, 2, '.', ''),
            'paid_hours' => number_format($row->paid_hours, 2, '.', ''),
            'unpaid_hours' => number_format($row->unpaid_hours, 2, '.', ''),
        ];
    }

    return response()->json(['searched_data' => $employeeData]);
}


    public function uploadTimesheet(Request $request)
    {
        $from_date = date('Y-m-d', strtotime($request->from_date));
        $to_date = date('Y-m-d', strtotime($request->to_date));
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        if ($request->file('file')) {
            $file = $request->file('file');
            $importedData = Excel::toCollection(collect([]), $file);

            if ($importedData->count() > 1) {
                $allRows = $importedData[1]->toArray();
                unset($allRows[0]);

                $existingTimesheets = Timesheet::where('from_date', $from_date)
                    ->where('to_date', $to_date)
                    ->get();

                foreach ($allRows as $row) {
                    $matchingTimesheet = $existingTimesheets->first(function ($item) use ($row) {
                        return $item->emp_number == $row[0] && $item->pay_type_name == $row[3];
                    });

                    $employeeData[] = [
                        'from_date' => $from_date,
                        'to_date' => $to_date,
                        'emp_number' => $row[0],
                        'last_name' => $row[1],
                        'first_name' => $row[2],
                        'pay_type_name' => $row[3],
                        'regular_hours' => number_format($row[4], 2, '.', ''),
                        'ot1_hours' => number_format($row[5], 2, '.', ''),
                        'paid_hours' => number_format($row[6], 2, '.', ''),
                        'unpaid_hours' => number_format($row[7], 2, '.', ''),
                    ];

                    $user_id = null;
                    $user = User::where('emp_number', $row[0])->first();
                    if ($user) {
                        $user_id = $user->id;
                    }
                    if ($matchingTimesheet) {
                        $matchingTimesheet->first_name = $row[2];
                        $matchingTimesheet->last_name = $row[1];
                        $matchingTimesheet->pay_type_name = $row[3];
                        $matchingTimesheet->regular_hours = $row[4];
                        $matchingTimesheet->ot1_hours = $row[5];
                        $matchingTimesheet->paid_hours = $row[6];
                        $matchingTimesheet->unpaid_hours = $row[7];

                        $matchingTimesheet->save();
                    } else {
                        $timesheet = new Timesheet();
                        $timesheet->user_id = $user_id;
                        $timesheet->from_date = $from_date;
                        $timesheet->to_date = $to_date;
                        $timesheet->emp_number = $row[0];
                        $timesheet->first_name = $row[2];
                        $timesheet->last_name = $row[1];
                        $timesheet->pay_type_name = $row[3];
                        $timesheet->regular_hours = $row[4];
                        $timesheet->ot1_hours = $row[5];
                        $timesheet->paid_hours = $row[6];
                        $timesheet->unpaid_hours = $row[7];

                        $timesheet->save();
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data uploaded successfully',
                    'report' => $employeeData,
                ]);
            } else {
                return response()->json(['success' => false, 'message' => 'Required Sheet Not Found.']);
            }
        } else {
            return response()->json(['success' => false, 'message' => 'File upload failed.']);
        }
    }
}
