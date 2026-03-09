<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpinLog extends Model
{
    protected $fillable = ['prize_id', 'prize_name'];

    public function prize()
    {
        return $this->belongsTo(Prize::class);
    }
}