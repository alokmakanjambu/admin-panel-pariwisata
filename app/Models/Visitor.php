<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'visit_date',
        'count',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'count' => 'integer',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    // Static method to record a visit
    public static function recordVisit($destinationId)
    {
        $today = now()->toDateString();
        
        $visitor = static::firstOrNew([
            'destination_id' => $destinationId,
            'visit_date' => $today,
        ]);

        $visitor->count = ($visitor->count ?? 0) + 1;
        $visitor->save();

        return $visitor;
    }
}
