<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetCompanyContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Get user's first company or from session
            $user = Auth::user();
            $companyId = session('current_company_id');

            if (!$companyId && $user->companies()->exists()) {
                $company = $user->companies()->first();
                session(['current_company_id' => $company->id]);
            }
        }

        return $next($request);
    }
}
