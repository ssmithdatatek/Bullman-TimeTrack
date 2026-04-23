<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TimesheetUploadController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['web', 'auth']], function(){
    Route::group(['prefix'=>'user','as'=>'user.'], function(){
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/create', [UserController::class, 'store'])->name('create');
        Route::get('/list', [UserController::class, 'list'])->name('list');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete', [UserController::class, 'delete'])->name('delete');
        Route::get('/visit/{id}', [UserController::class, 'visit'])->name('visit');
        Route::put('/updateown/{id}', [UserController::class, 'updateown'])->name('updateown');
    });

    Route::group(['prefix'=>'setting', 'as'=>'setting.'], function(){
        Route::get('/create', [SettingController::class, 'create'])->name('create');
        Route::post('/create', [SettingController::class, 'store'])->name('create');
    });

    Route::group(['prefix' => 'job', 'as'=>'job.'], function(){
        Route::get('/progress', [JobController::class, 'progressjob'])->name('progress');
        Route::get('/process', [JobController::class, 'processjob'])->name('process');
        Route::get('/start', [JobController::class, 'startjob'])->name('start');
        Route::get('/complete/{id}', [JobController::class, 'completejob'])->name('complete');
        Route::post('/complete', [JobController::class, 'savejob'])->name('complete');
        Route::post('/create', [JobController::class, 'store'])->name('create');
        Route::post('/update', [JobController::class, 'update'])->name('update');
        Route::post('/updateauto', [JobController::class, 'updateAuto'])->name('updateAuto');
        Route::get('/autocomplete-search', [JobController::class, 'autocompleteSearch'])->name('autocomplete-search');
        Route::get('/manage', [JobController::class, 'managejob'])->name('manage');
        Route::post('/filter', [JobController::class, 'filterjob'])->name('filter');
        Route::get('/edit/{id}', [JobController::class, 'editjob'])->name('edit');
        Route::post('/edit', [JobController::class, 'updatejob'])->name('edit');
        Route::post('/update-detail', [JobController::class, 'updatejobdetail'])->name('updatedetail');
        Route::delete('/delete', [JobController::class, 'deletejob'])->name('delete');
        Route::delete('/delete-job', [JobController::class, 'deletewholejob'])->name('deleteJob');
        Route::get('/checkrecord', [JobController::class, 'checkrecord'])->name('checkrecord');
    });

    Route::group(['prefix' => 'machine', 'as'=>'machine.'], function(){
        Route::get('/create', [MachineController::class, 'create'])->name('create');
        Route::post('/create', [MachineController::class, 'store'])->name('create');
        Route::get('/list', [MachineController::class, 'list'])->name('list');
        Route::get('/edit/{id}', [MachineController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MachineController::class, 'update'])->name('update');
    });

    Route::group(['prefix' => 'part', 'as'=>'part.'], function(){
        Route::get('/create', [PartController::class, 'create'])->name('create');
        Route::post('/create', [PartController::class, 'store'])->name('create');
        Route::get('/list', [PartController::class, 'list'])->name('list');
        Route::get('/edit/{id}', [PartController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PartController::class, 'update'])->name('update');
        Route::post('/upload', [PartController::class, 'upload'])->name('upload');
    });

    Route::group(['prefix' => 'report', 'as'=>'report.'], function(){
        Route::get('/employee', [ReportController::class, 'employee'])->name('employee');
        Route::post('/employee', [ReportController::class, 'filteremployee'])->name('employee');
        Route::get('/partnumber', [ReportController::class, 'partnumber'])->name('partnumber');
        Route::post('/partnumber', [ReportController::class, 'filterpartnumber'])->name('partnumber');
        Route::get('/timesheet', [ReportController::class, 'timesheet'])->name('timesheet');
        Route::post('/timesheet', [ReportController::class, 'filtertimesheet'])->name('timesheet');
        Route::get('/partnumber/standard', [ReportController::class, 'partnumberStandard'])->name('partnumberStandard');
        Route::post('/partnumber/standard', [ReportController::class, 'filterpartnumberStandard'])->name('partnumberStandard');
        Route::get('/timesheet/standard', [ReportController::class, 'timesheetStandard'])->name('timesheetStandard');
        Route::post('/timesheet/standard', [ReportController::class, 'filtertimesheetStandard'])->name('timesheetStandard');
        Route::post('/timesheet/standard/upload', [ReportController::class, 'uploadTimesheet'])->name('uploadTimesheet');
    });

    Route::group(['prefix' => 'upload', 'as' => 'upload.'], function(){
        Route::get('/timesheet', [TimesheetUploadController::class, 'upload'])->name('timesheet');
        // Route::post('/timesheet/standard', [ReportController::class, 'filtertimesheetStandard'])->name('timesheetStandard');
        Route::post('/timesheet/standard', [TimesheetUploadController::class, 'uploadTimesheet'])->name('uploadTimesheet');
        Route::post('/timesheet/standard/search', [TimesheetUploadController::class, 'searchTimesheet'])->name('SearchTimesheetData');
    });
});
