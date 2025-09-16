<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id', 'user_id', 'assigned_date', 'return_date', 'notes'
    ];

    protected $casts = [
        'assigned_date' => 'datetime',
        'return_date' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class)->withDefault([
            'name' => 'Unknown Asset',
            'asset_tag' => 'N/A'
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Unknown User'
        ]);
    }

    // Accessor for safe asset name access
    public function getAssetNameAttribute()
    {
        return $this->asset ? $this->asset->name : 'Unknown Asset';
    }

    // Accessor for safe user name access
    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->name : 'Unknown User';
    }
}