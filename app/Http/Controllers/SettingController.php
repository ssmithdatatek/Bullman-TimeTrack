<?php

namespace App\Http\Controllers;

use App\Models\Setting;
// use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function create()
    {
        $active_main = 'setting';
        $active_sub = 'setting_create';

        return view('setting.create', compact('active_main', 'active_sub'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'end_date' => 'required'
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator);
        } else {
            $user_id = Auth::user()->id;
            // Setting::create([
            //     'user_id' => $user_id,
            //     'end_date' => $request->end_date,
            // ]);
            $userSetting = Setting::where('id', 1)->first();

            if ($userSetting) {
                // Update the existing setting
                $userSetting->update([
                    'user_id' => $user_id,
                    'end_date' => $request->end_date,
                ]);
            } else {
                // Create a new setting
                Setting::create([
                    'user_id' => $user_id,
                    'end_date' => $request->end_date,
                ]);
            }
        }
        Session::flash('message', 'Time Updated Successfully');
        return back();
    }
}
