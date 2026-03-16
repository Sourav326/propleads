<?php

namespace App\Traits;

use App\Scopes\CompanyScope;
use Illuminate\Support\Facades\Auth;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany()
    {
        static::addGlobalScope(new CompanyScope);
        
        static::creating(function ($model) {
            if (Auth::check() && !$model->company_id) {
                $model->company_id = Auth::user()->company_id;
            }
        });
    }
    
    public function company()
    {
        return $this->belongsTo(\App\Models\Company::class);
    }
    
    public function scopeForCurrentCompany($query)
    {
        if (Auth::check()) {
            return $query->where('company_id', Auth::user()->company_id);
        }
        return $query;
    }
}