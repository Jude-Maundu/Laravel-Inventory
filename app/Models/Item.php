<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = [
        "name", "category", "status", "location",
        "assigned_to", "assigned_by", "last_updated_by",
        "last_updated_at", "notes"
    ];

    protected $casts = [
        "last_updated_at" => "datetime",
    ];

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, "item_id");
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    public function checklists(): HasMany
    {
        return $this->hasMany(Checklist::class);
    }
}
