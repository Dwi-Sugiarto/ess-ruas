<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class SuspiciousActivityDetection
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $whitelistedIps = [
            '192.168.1.25', // Add your trusted IPs here
        ];

        $userAgent = $request->header('User-Agent');
        $ip = $request->ip();
        $requestUri = htmlspecialchars($request->getRequestUri(), ENT_QUOTES, 'UTF-8'); // Sanitize URI
        $requestContent = $request->getContent();

        // Check if the IP is whitelisted
        if (in_array($ip, $whitelistedIps)) {
            return $next($request); // Skip security checks for whitelisted IPs
        }

        // Check for suspicious user agents
        if (!$userAgent || stripos($userAgent, 'curl') !== false || stripos($userAgent, 'bot') !== false) {
            Log::warning("Suspicious user agent detected from IP: $ip, URI: $requestUri, User Agent: $userAgent");
            return response()->json(['message' => 'Suspicious activity detected'], 403);
        }

        // Detect malicious content (e.g., base64, shell commands)
        if (preg_match('/(shell_exec|base64_decode|exec|passthru)/i', $requestContent)) {
            Log::warning("Suspicious request blocked from IP: $ip, content: $requestContent");
            return response()->json(['message' => 'Suspicious activity detected'], 403);
        }

        // Detect multiple failed login attempts (example for login route)
        if ($requestUri == '/login') {
            $failedAttempts = Cache::get('failed_attempts_' . $ip, 0);

            if ($failedAttempts >= 5) {
                Log::warning("Multiple failed login attempts detected from IP: $ip");
                return response()->json(['message' => 'Too many login attempts'], 429);
            }
        }

        return $next($request);
    }
}
