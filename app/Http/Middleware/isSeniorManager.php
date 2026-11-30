<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;
class isSeniorManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::user() || !in_array(Auth::user()->role, ['super', 'seniormanager'])) {
            if ($request->ajax()) {
                return response()->json(null, 403);
            }
            return redirect('/login');
        }
        return $next($request);
    }
}
