<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'company_name',
        'phone',
        'website',
        'service',
        'message',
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
                ->orWhere('message', 'like', $like);
        });
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (blank($status)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    public function scopeFilterService(Builder $query, ?string $service): Builder
    {
        if (blank($service)) {
            return $query;
        }

        return $query->where('service', $service);
    }
}
