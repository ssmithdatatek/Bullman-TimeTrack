<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    use HasFactory;
    protected $table = "timesheet";
    protected $fillable = [
        'user_id',
        'from_date',
        'to_date',
        'emp_number',
        'first_name',
        'last_name',
        'pay_type_name',
        'regular_hours',
        'ot1_hours',
        'paid_hours',
        'unpaid_hours'
    ];
    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
