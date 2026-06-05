<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;

class ResolveOrganization
{
    public function handle(Request $request, Closure $next)
    {
        $token = $this->getBearerToken($request);

        if (!$token) {
            return response()->json([
                'message' => 'Unauthorized.',
                'errors' => [
                    'authorization' => [
                        'Missing bearer token.'
                    ]
                ]
            ], 401);
        }

        $organization = Organization::where('api_token', $token)->first();

        if (!$organization) {
            return response()->json([
                'message' => 'Unauthorized.',
                'errors' => [
                    'authorization' => [
                        'Invalid API token.'
                    ]
                ]
            ], 401);
        }

        // Store globally for request lifecycle
        app()->instance('currentOrganization', $organization);

        return $next($request);
    }

    private function getBearerToken(Request $request): ?string
    {
        $header = $request->header('Authorization');

        if (!$header || strpos($header, 'Bearer ') !== 0) {
            return null;
        }

        return substr($header, 7);
    }
}