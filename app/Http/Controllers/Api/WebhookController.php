<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessWebhookEvent;
use App\Models\Project;
use App\Models\WebhookSource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{

    public function handle(Request $request, $project_id, $source_key)
    {
        $project = Project::withoutGlobalScopes()->where('id', $project_id)->firstOrFail();

        $source = WebhookSource::withoutGlobalScopes()
            ->where('project_id', $project->id)
            ->where('source_key', $source_key)
            ->where('is_active', true)
            ->firstOrFail();

        ProcessWebhookEvent::dispatch(
            $source,
            $request->all(),
            $request->headers->all()
        );

        return response()->json(['message' => 'Webhook accepted'], 202);
    }

}
