<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;


class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'api_token',
        'plan',
        'timezone',
    ];

    protected static function booted(): void
    {
        static::creating(function ($organization) {
            $organization->uuid ??= (string) Str::uuid();
            $organization->api_token ??= Str::random(60);
        });
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
