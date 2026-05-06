<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidUserRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization');
        if (! $token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $token = str_replace('Bearer ', '', $token);

        $user = User::where('token', $token)->first();
        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $request->merge(['user' => $user]);

        return $next($request);
    }
}
