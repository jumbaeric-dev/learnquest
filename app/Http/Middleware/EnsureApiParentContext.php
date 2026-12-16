<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiParentContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isParent()) {
            return response()->json([
                'message' => 'A parent account is required.',
                'code' => 'parent_required',
            ], 403);
        }

        return $next($request);
    }
}
