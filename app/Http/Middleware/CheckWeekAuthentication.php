<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Week;

class CheckWeekAuthentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $weekSlug = $request->route('week');

        $week = Week::where('slug', $weekSlug)->first();

        if (!$week || !session()->has('authenticated_week_' . $week->id)) {
            return redirect()->route('week.login', ['week' => $weekSlug]);
        }

        return $next($request);
    }
}
