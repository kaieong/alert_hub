<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\SubscriberResource;
use App\Http\Requests\StoreSubscriberRequest;
use App\Models\Project;

class SubscriberController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Project $project)
    {
        return SubscriberResource::collection(
            $project->subscribers()
                ->paginate(20)
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSubscriberRequest $request, Project $project)
    {
        $subscriber = $project
            ->subscribers()
            ->create($request->all());

        return new SubscriberResource($subscriber);
    }

    
}
