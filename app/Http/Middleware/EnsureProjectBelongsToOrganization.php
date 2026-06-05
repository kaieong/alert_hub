<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Project;

class EnsureProjectBelongsToOrganization
{
    public function handle($request, Closure $next)
    {
        $projectId = $request->route('project');

        $organization = app('currentOrganization');

        $project = Project::where('organization_id', $organization->id)
            ->findOrFail($projectId);

        $request->attributes->set('project', $project);

        return $next($request);
    }
}