<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */

    //  Untul Validasi Login
    // ... Berfungsi untuk hak akses
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            return redirect('login');
        }

        $userLevel = $request->user()->level;
        
        if (in_array($userLevel, $roles)) {
            return $next($request);
        }

        if ($request->ajax()) {
            return response()->json(['error' => 'Unauthorized.'], 403);
        }

        return redirect()->back()->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}
