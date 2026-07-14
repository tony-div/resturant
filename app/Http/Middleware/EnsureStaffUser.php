<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffUser
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if($user->role === 'client') {
            return response()->json([
                'status' => 'error',
                'message' => 'this action is only available for staff users',
            ], Response::HTTP_FORBIDDEN);
        }
        return $next($request);
    }
}
