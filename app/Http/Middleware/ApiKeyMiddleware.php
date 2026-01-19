<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $apiKey = $request->header('X-API-KEY');
        $validApiKey = env('API_KEY');

        // Check if API key is present in .env
        if (empty($validApiKey)) {
            return response()->json([
                'status' => 'error',
                'message' => 'API key not configured on server',
            ], 500);
        }

        // Check if API key header is present
        if (empty($apiKey)) {
            return response()->json([
                'status' => 'error',
                'message' => 'API key is required',
            ], 401);
        }

        // Validate API key
        if ($apiKey !== $validApiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid API key',
            ], 403);
        }

        return $next($request);
    }
}

