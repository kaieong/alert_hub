<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope('tenant', function (Builder $builder) {

            if (!app()->bound('currentOrganization')) {
                return;
            }

            $org = app()->make('currentOrganization');

            if ($org) {
                $builder->where($builder->getModel()->getTable() . '.organization_id', $org->id);
            }
        });

        static::creating(function ($model) {

            if (!app()->bound('currentOrganization')) {
                return;
            }

            $org = app()->make('currentOrganization');

            if ($org) {
                $model->organization_id = $org->id;
            }
        });
    }
}