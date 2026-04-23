<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    public const WORK_ORDER_PREFIX = 'WO-02-';

    protected $table= "jobs";

    protected $fillable = [
        'user_id',
        'started_date',
        'machine_id',
        'partnumber_id',
        'work_order_number',
        'active',
        'complete',
        'recorded_date',
        'qty_good',
        'qty_bad',
        'time_to_complete',
        'part_hr'
    ];

    public function machine() {
        return $this->belongsTo(Machine::class, 'machine_id', 'id');
    }

    public function part() {
        return $this->belongsTo(Part::class, 'partnumber_id', 'id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function job_track() {
        return $this->hasMany(JobTimeTrackingDetails::class)->with("user");
    }

    /**
     * Display label for job lists and reports: "{full work order} P/N {part number}" when a work order exists.
     */
    public static function formatWorkOrderPart(?string $workOrderNumber, string $partNumber): string
    {
        $wo = trim((string) $workOrderNumber);
        if ($wo !== '') {
            return $wo . ' P/N ' . $partNumber;
        }

        return $partNumber;
    }
}
