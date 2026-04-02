<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['item_id', 'action', 'description', 'user_id'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
