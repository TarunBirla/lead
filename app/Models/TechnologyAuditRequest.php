<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechnologyAuditRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'company_name',
        'website',
        'industry',
        'company_size',
        'main_challenge',
        'additional_message',
        'status',
        'admin_notes',
        'ip_address',
        'submission_hash',
    ];

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%' . trim($term) . '%';

        return $query->where(function (Builder $sub) use ($like) {
            $sub->where('name', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('company_name', 'like', $like)
                ->orWhere('website', 'like', $like)
                ->orWhere('main_challenge', 'like', $like);
        });
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeFilterIndustry(Builder $query, ?string $industry): Builder
    {
        if (blank($industry)) {
            return $query;
        }

        return $query->where('industry', $industry);
    }
}
