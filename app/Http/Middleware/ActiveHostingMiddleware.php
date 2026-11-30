<?php

namespace App\Http\Middleware;

use App\Models\UserHosting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveHostingMiddleware
{
   /**
 * Handle an incoming request.
 *
 * @param Closure(Request): (Response) $next
 */
public function handle(Request $request, Closure $next)
{
    if (!Auth::check()) {
        abort(401, 'Трябва да влезете в профила си.');
    }

    $hasActiveHosting = UserHosting::where('user_id', Auth::id())
        ->where('status', UserHosting::STATUS_ACTIVE)
        ->exists();

    if (!$hasActiveHosting) {
        return response()->view('errors.Dashboard.NoActiveHostingSubscription', [], 403);
    }

    return $next($request);
}
}
