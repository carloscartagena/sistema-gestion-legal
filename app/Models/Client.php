<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'client_type',
        'document_type',
        'document_number',
        'email',
        'phone',
        'address',
        'city',
        'company_name',
        'company_nit',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Client types
    public const TYPE_NATURAL = 'natural';
    public const TYPE_JURIDICA = 'juridica';

    public const CLIENT_TYPES = [
        self::TYPE_NATURAL,
        self::TYPE_JURIDICA,
    ];

    // Document types
    public const DOC_CI = 'CI';
    public const DOC_NIT = 'NIT';
    public const DOC_PASSPORT = 'pasaporte';
    public const DOC_OTHER = 'otro';

    public const DOCUMENT_TYPES = [
        self::DOC_CI,
        self::DOC_NIT,
        self::DOC_PASSPORT,
        self::DOC_OTHER,
    ];

    // Scopes
    public function scopeSearch($query, ?string $search)
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('document_number', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('company_name', 'like', "%{$search}%");
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('client_type', $type);
    }

    // Relationships
    public function cases()
    {
        return $this->hasMany(LegalCase::class);
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        if ($this->client_type === self::TYPE_JURIDICA && $this->company_name) {
            return $this->company_name;
        }
        return "{$this->first_name} {$this->last_name}";
    }

    public function getInitialsAttribute(): string
    {
        if ($this->client_type === self::TYPE_JURIDICA && $this->company_name) {
            $words = explode(' ', $this->company_name);
        } else {
            $words = [$this->first_name, $this->last_name];
        }

        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return $initials;
    }

    public function getActiveCasesCountAttribute(): int
    {
        return $this->cases()->whereNotIn('status', ['closed', 'archived'])->count();
    }
}
