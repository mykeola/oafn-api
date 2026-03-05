<?php

namespace Modules\Admin\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Modules\Admin\Models\Admin;

class RequireAdminInstance
{
    public function handle(Request $request, Closure $next): Response
    {
        // auth('sanctum')->user() resolves the exact model the token was issued to.
        // We ensure it is not null, AND it is specifically an instance of our Admin model.
        $user = auth('sanctum')->user();

        if (!$user || !($user instanceof Admin)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. This endpoint is restricted to Administrators.'
            ], 403);
        }

        return $next($request);
    }
}