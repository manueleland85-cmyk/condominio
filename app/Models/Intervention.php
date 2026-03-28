<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'condo_id',
        'title',
        'description',
        'status',
        'urgency',
    ];

    public function condominium(): BelongsTo
    {
        return $this->belongsTo(Condominium::class, 'condo_id');
    }
}
