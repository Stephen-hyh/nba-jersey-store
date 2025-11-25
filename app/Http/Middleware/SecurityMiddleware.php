<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check for common SQL injection patterns in all input
        $inputs = $request->all();
        
        foreach ($inputs as $key => $value) {
            if (is_string($value) && $this->containsSqlInjection($value)) {
                return redirect()->back()
                    ->with('error', 'Invalid input detected. Please use normal text only.')
                    ->withInput();
            }
        }

        return $next($request);
    }

    /**
     * Check if input contains SQL injection patterns
     */
    private function containsSqlInjection($input): bool
    {
        $patterns = [
            '/[\'";\\\\]/',
            '/union\s+select/i',
            '/drop\s+table/i',
            '/delete\s+from/i',
            '/insert\s+into/i',
            '/update\s+set/i',
            '/exec\s*\(/i',
            '/<script/i',
            '/javascript:/i',
            '/onload\s*=/i',
            '/onerror\s*=/i'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }

        return false;
    }
}
