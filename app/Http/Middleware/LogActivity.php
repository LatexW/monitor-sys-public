<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ActivityLog;

class LogActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip internal monitoring endpoints
        if ($request->is('api/inactivity/*')) {
            return $next($request);
        }

        $response = $next($request);

        // Basic, safe logging aligned with Phase 3 scope
        if (auth()->check() && $response->isSuccessful()) {
            $action = $this->inferAction($request);
            if ($action) {
                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => $action,
                    'description' => ucfirst($action),
                    'ip_address' => $request->ip(),
                    'user_agent' => (string) $request->userAgent(),
                ]);
            }
        }

        return $response;
    }

    protected function inferAction(Request $request): ?string
    {
        $method = $request->method();
        $path = $request->path();

        if (str_contains($path, 'login') && $method === 'POST') return 'login';
        if (str_contains($path, 'logout')) return 'logout';
        if ($method === 'POST') return 'create';
        if ($method === 'PUT' || $method === 'PATCH') return 'update';
        if ($method === 'DELETE') return 'delete';
        if ($method === 'GET' && str_contains($path, 'download')) return 'download';
        if ($method === 'POST' && str_contains($path, 'upload')) return 'upload';
        return null;
    }
}
