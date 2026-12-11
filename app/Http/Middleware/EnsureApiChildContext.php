<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiChildContext
{
    /**
     * Child tokens act as their own child. Parent tokens must name one of
     * their active children in X-Child-Id and are then in preview mode,
     * exactly like the web parent preview.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Unauthenticated.',
                'code' => 'unauthenticated',
            ], 401);
        }

        if ($user->isParent()) {
            $childId = (int) $request->header('X-Child-Id');

            $child = $childId > 0
                ? $user->children()->whereKey($childId)->where('is_active', true)->first()
                : null;

            if (! $child) {
                return response()->json([
                    'message' => 'Send a valid X-Child-Id header to preview one of your children.',
                    'code' => 'child_required',
                ], 403);
            }

            $request->attributes->set('api_child_id', $child->id);

            return $next($request);
        }

        $child = $user->child;

        if (! $child || ! $child->is_active) {
            return response()->json([
                'message' => 'This child account is not active.',
                'code' => 'child_inactive',
            ], 403);
        }

        return $next($request);
    }
}