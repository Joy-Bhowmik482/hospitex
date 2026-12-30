<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class LabTest extends BaseModel
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'specimen_type',
        'unit',
        'reference_range',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(LabOrderItem::class);
    }
}
