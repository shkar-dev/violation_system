<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meter extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_number',
        'subscriber_name',
        'subscriber_number',
        'classic_meter',
        'new_smart_meter',
        'replaced_smart_meter',
        'date',
        'user_id',
        'note',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->belongsToMany(Image::class);
    }
}
