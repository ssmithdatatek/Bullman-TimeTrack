<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $table = "setting";
    protected $fillable = [
        'user_id',
        'end_date'
    ];
    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function setTimeFieldAttribute($value)
    {
        $this->attributes['end_time'] = $value . ':00'; // Append :00 for the seconds part
    }
}
