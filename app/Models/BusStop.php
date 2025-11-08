<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusStop extends Model
{
    use HasFactory;

    protected $fillable = ['location', 'city', 'region', 'country'];

    public $timestamps = false;
}

