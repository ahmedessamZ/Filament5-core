<?php

namespace App\Http\Middleware;

use App\Http\Responses\ErrorResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class ApiKeyMiddleware
{
    const API_KEY_HEADER = "x-api-key";

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header(self::API_KEY_HEADER) != env('X_API_KEY')) {
            return (new ErrorResponse(__('Invalid header api key'), null , HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }

        return $next($request);
    }
}
