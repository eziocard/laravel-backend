<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bus extends Model
{
    //
    use HasFactory;
    protected $fillable = ['line','variant','city','region'];
    public $timeStamps = false;

}
