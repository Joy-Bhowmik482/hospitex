<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabOrderItem extends BaseModel
{
    protected $fillable = [
        'lab_order_id',
        'lab_test_id',
        'test_code_snapshot',
        'test_name_snapshot',
        'specimen_type_snapshot',
        'unit_snapshot',
        'reference_range_snapshot',
        'result_value',
        'result_notes',
        'status',
        'entered_by',
        'entered_at',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'entered_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(LabOrder::class, 'lab_order_id');
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }

    public function enteredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'entered_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
