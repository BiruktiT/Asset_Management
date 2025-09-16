<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_tag', 'name', 'description', 'category_id', 
        'department_id', 'model', 'serial_number', 'purchase_price',
        'purchase_date', 'status', 'specifications', 'image'
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class)->withDefault([
            'name' => 'Uncategorized'
        ]);
    }

    public function department()
    {
        return $this->belongsTo(Department::class)->withDefault([
            'name' => 'No Department'
        ]);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function currentAssignment()
    {
        return $this->hasOne(Assignment::class)->whereNull('return_date');
    }

    // Accessor for safe category name access
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : 'Uncategorized';
    }

    // Accessor for safe department name access
    public function getDepartmentNameAttribute()
    {
        return $this->department ? $this->department->name : 'No Department';
    }
}