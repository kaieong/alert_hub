<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToProject
{
    protected static function bootBelongsToProject()
    {
        static::addGlobalScope('project', function (Builder $builder) {

            if (!app()->bound('currentOrganization')) {
                return;
            }

            $org = app()->make('currentOrganization');

            if (!$org) {
                return;
            }

            $projectIds = $org->projects()->pluck('id');

            $builder->whereIn($builder->getModel()->getTable() . '.project_id', $projectIds);
        });

        static::creating(function ($model) {

            if (!app()->bound('currentOrganization')) {
                return;
            }

            $org = app()->make('currentOrganization');

            if (!$org) {
                return;
            }

            // auto-assign project if provided in request context
            if (request()->has('project_id')) {
                $projectId = request()->get('project_id');

                // ensure project belongs to this org (security check)
                $exists = $org->projects()
                    ->where('id', $projectId)
                    ->exists();

                if ($exists) {
                    $model->project_id = $projectId;
                }
            }
        });
    }
}