<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTimeTrackingDetails extends Model {

    use HasFactory;

    protected $table = "job_time_tracking_details";
    protected $fillable = [
        'user_id',
        'job_id',
        'machine_id',
        'start_date',
        'end_date',
        'time_to_complete',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function job() {
        return $this->belongsTo(Job::class, 'job_id', 'id');
    }

}
