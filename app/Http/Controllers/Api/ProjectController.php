<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ProjectResource;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Support\LoadsIncludes;

class ProjectController extends Controller
{
     use LoadsIncludes;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Project::query();

        $this->loadIncludes(
            $query,
            $request,
            [
                'subscribers',
                'alertRules',
                'notifications',
                'webhookSources'
            ]
        );

        return ProjectResource::collection(
            $query->paginate()
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreProjectRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProjectRequest $request)
    {
        $project = Project::create([
            // 'organization_id' => tenant()->id,
            'name' => $request->name,
            'description' => $request->description ?? null,
        ]);

        return new ProjectResource($project);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Project $project)
    {
        $this->loadIncludes(
            $project->newQuery()->whereKey($project->id),
            $request,
            [
                'subscribers',
                'alertRules',
                'notifications',
                'webhookSources'
            ]
        );

        $project->loadMissing(
            array_filter(
                explode(',', $request->includes)
            )
        );

        return new ProjectResource($project);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProjectRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        return new ProjectResource($project);
    }

}
