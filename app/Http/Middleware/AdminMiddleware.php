<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. ឆែកថាមាន Login ហើយឬនៅ
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login first.');
        }

        // 2. ឆែកសិទ្ធិ Admin ដោយប្រើ column 'is_admin' (តម្លៃ 1 គឺជា Admin)
        // យើងប្រើ != 1 ដើម្បីបដិសេធអ្នកដែលមិនមែនជា Admin
        if (Auth::user()->is_admin != 1) {
            return redirect('/')->with('error', 'Access denied. You do not have admin privileges.');
        }

        // 3. បើត្រឹមត្រូវ អនុញ្ញាតឱ្យបន្តទៅកាន់ទំព័រ Admin
        return $next($request);
    }
}