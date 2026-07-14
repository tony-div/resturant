<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureManagerUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $isManager = $user->isManager();
        if ($isManager === false) {
            return response()->json([
                'status' => 'error',
                'message' => 'this action is only available for manager users',
            ], Response::HTTP_FORBIDDEN);
        } else {
            return $next($request);
        }
    }
}
