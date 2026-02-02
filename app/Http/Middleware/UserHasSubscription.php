<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserHasSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        
        
        if ($user->in_free_trial ) { // commit add subecriptions and status is active 
            return $next($request);
        }

        return response()->json([
            "status" => 403,
            "message" => __("You need to subscribe to access this feature")
        ], 403);
    }
}
