<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Lead extends Model
{
    protected $fillable = [
        'company_id',
        'assigned_to',
        'name',
        'email',
        'phone',
        'status',
        'budget',
        'preferred_location',
        'source',
        'notes',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function scopeForCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }

    public static function getStatuses(): array
    {
        return [
            'new'         => 'New',
            'contacted'   => 'Contacted',
            'qualified'   => 'Qualified',
            'proposal'    => 'Proposal',
            'negotiation' => 'Negotiation',
            'won'         => 'Won',
            'lost'        => 'Lost',
        ];
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'new'         => 'bg-blue-100 text-blue-800',
            'contacted'   => 'bg-yellow-100 text-yellow-800',
            'qualified'   => 'bg-purple-100 text-purple-800',
            'proposal'    => 'bg-orange-100 text-orange-800',
            'negotiation' => 'bg-pink-100 text-pink-800',
            'won'         => 'bg-green-100 text-green-800',
            'lost'        => 'bg-red-100 text-red-800',
            default       => 'bg-gray-100 text-gray-800',
        };
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }
}