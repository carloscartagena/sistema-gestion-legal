<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalCase extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'legal_cases';

    protected $fillable = [
        'case_number',
        'title',
        'description',
        'case_type',
        'status',
        'priority',
        'client_id',
        'lawyer_id',
        'court',
        'judge',
        'filing_date',
        'closing_date',
        'notes',
    ];

    protected $casts = [
        'filing_date' => 'date',
        'closing_date' => 'date',
    ];

    // Case types
    public const TYPE_CIVIL = 'civil';
    public const TYPE_PENAL = 'penal';
    public const TYPE_LABORAL = 'laboral';
    public const TYPE_FAMILIAR = 'familiar';
    public const TYPE_COMERCIAL = 'comercial';
    public const TYPE_ADMINISTRATIVO = 'administrativo';
    public const TYPE_CONSTITUCIONAL = 'constitucional';

    public const CASE_TYPES = [
        self::TYPE_CIVIL,
        self::TYPE_PENAL,
        self::TYPE_LABORAL,
        self::TYPE_FAMILIAR,
        self::TYPE_COMERCIAL,
        self::TYPE_ADMINISTRATIVO,
        self::TYPE_CONSTITUCIONAL,
    ];

    // Statuses
    public const STATUS_OPEN = 'open';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_PENDING = 'pending';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_ARCHIVED = 'archived';

    public const STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_IN_PROGRESS,
        self::STATUS_PENDING,
        self::STATUS_CLOSED,
        self::STATUS_ARCHIVED,
    ];

    // Priorities
    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';

    public const PRIORITIES = [
        self::PRIORITY_LOW,
        self::PRIORITY_MEDIUM,
        self::PRIORITY_HIGH,
        self::PRIORITY_URGENT,
    ];

    // Scopes
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('case_type', $type);
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', [self::STATUS_CLOSED, self::STATUS_ARCHIVED]);
    }

    public function scopeForLawyer($query, int $lawyerId)
    {
        return $query->where('lawyer_id', $lawyerId);
    }

    // Relationships
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function lawyer()
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }

    public function hearings()
    {
        return $this->hasMany(Hearing::class, 'case_id');
    }

    // Static methods
    public static function generateCaseNumber(): string
    {
        $year = date('Y');
        $lastCase = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastCase && preg_match('/(\d+)$/', $lastCase->case_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('CASO-%s-%04d', $year, $nextNumber);
    }

    // Accessors
    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'open' => 'Abierto',
            'in_progress' => 'En Progreso',
            'pending' => 'Pendiente',
            'closed' => 'Cerrado',
            'archived' => 'Archivado',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getTypeLabelAttribute(): string
    {
        $labels = [
            'civil' => 'Civil',
            'penal' => 'Penal',
            'laboral' => 'Laboral',
            'familiar' => 'Familiar',
            'comercial' => 'Comercial',
            'administrativo' => 'Administrativo',
            'constitucional' => 'Constitucional',
        ];

        return $labels[$this->case_type] ?? $this->case_type;
    }

    public function getPriorityLabelAttribute(): string
    {
        $labels = [
            'low' => 'Baja',
            'medium' => 'Media',
            'high' => 'Alta',
            'urgent' => 'Urgente',
        ];

        return $labels[$this->priority] ?? $this->priority;
    }
}
