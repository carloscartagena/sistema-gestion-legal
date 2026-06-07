<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Hearing extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'title',
        'description',
        'hearing_date',
        'hearing_time',
        'location',
        'court_room',
        'status',
        'result',
        'notes',
    ];

    protected $casts = [
        'hearing_date' => 'date',
    ];

    // Statuses
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_POSTPONED = 'postponed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_SCHEDULED,
        self::STATUS_COMPLETED,
        self::STATUS_POSTPONED,
        self::STATUS_CANCELLED,
    ];

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('hearing_date', '>=', Carbon::today())
                     ->where('status', self::STATUS_SCHEDULED)
                     ->orderBy('hearing_date', 'asc')
                     ->orderBy('hearing_time', 'asc');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('hearing_date', Carbon::today())
                     ->where('status', self::STATUS_SCHEDULED);
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('hearing_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ])->where('status', self::STATUS_SCHEDULED);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Relationships
    public function legalCase()
    {
        return $this->belongsTo(LegalCase::class, 'case_id');
    }

    // Accessors
    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'scheduled' => 'Programada',
            'completed' => 'Completada',
            'postponed' => 'Pospuesta',
            'cancelled' => 'Cancelada',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->hearing_date
            ? $this->hearing_date->format('d/m/Y')
            : '';
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->hearing_date >= Carbon::today()
            && $this->status === self::STATUS_SCHEDULED;
    }
}
