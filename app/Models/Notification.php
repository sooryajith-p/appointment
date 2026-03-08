<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $guarded = ['id'];

    public function patient()
    {
        return $this->belongsTo(Patient::class)->withTrashed();
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class)->withTrashed();
    }
}
