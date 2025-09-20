<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeterImage extends Model
{
    use HasFactory;
    protected $fillable = ['meter_id', 'image_id'];
}
