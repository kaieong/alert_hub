<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAlertRuleRequest;
use App\Http\Resources\AlertRuleResource;
use App\Models\Project;

class AlertRuleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Project $project)
    {
        $rules = $project->alertRules()
            ->latest()
            ->paginate(20);

        return AlertRuleResource::collection($rules);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store( StoreAlertRuleRequest $request,  Project $project ) 
    {
        $rule = $project->alertRules()->create([
            'name' => $request->name,
            'source_type' => $request->source_type,
            'event_type' => $request->event_type,
            'conditions' => $request->conditions,
            'action' => $request->action,
            'priority' => $request->priority,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return (new AlertRuleResource($rule))
            ->response()
            ->setStatusCode(201);
    }

    
}
