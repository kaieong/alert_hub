<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreWebhookSourceRequest;
use App\Http\Resources\WebhookSourceResource;
use App\Models\Project;

class WebhookSourceController extends Controller
{

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store( StoreWebhookSourceRequest $request, Project $project ) 
    {
        $webhookSource = $project->webhookSources()->create([
            'source_key' => $request->source_key,
            'source_type' => $request->source_type,
            'name' => $request->name,
            'signing_secret' => $request->signing_secret,
            'event_mappings' => $request->event_mappings,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return (new WebhookSourceResource($webhookSource))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
