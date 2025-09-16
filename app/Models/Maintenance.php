<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id', 'description', 'scheduled_date', 'completion_date',
        'status', 'cost', 'notes'
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'completion_date' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class)->withDefault([
            'name' => 'Unknown Asset',
            'asset_tag' => 'N/A'
        ]);
    }

    // Accessor for safe asset name access
    public function getAssetNameAttribute()
    {
        return $this->asset ? $this->asset->name : 'Unknown Asset';
    }
}