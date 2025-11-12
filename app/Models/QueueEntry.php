<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueEntry extends Model
{
    protected $fillable = ['user_id', 'position', 'active'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
