<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class LogRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $data = [
            "method" => $request->method(),
            "url" => $request->fullUrl(),
            "headers" => $request->headers->all(),
            "body" => $request->all(),
            "ip" => $request->ip()
        ];

        // dd($data);

        Log::info("Request Data: ", $data);

        return $next($request);
    }

    public function terminate(Request $request, Response $response)
    {
        Log::info("Response Status: " , [
            "status" => $response->getStatusCode(),
            "headers" => $response->headers->all(),
            "body" => $response->getContent()
        ]);
    }
}
