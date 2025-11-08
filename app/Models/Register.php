<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
    protected $fillable = ['bus_id', 'bus_stop_id'];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function busStop()
    {
        return $this->belongsTo(BusStop::class);
    }
}
