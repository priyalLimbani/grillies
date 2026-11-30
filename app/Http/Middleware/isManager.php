<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class isManager
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request $request
   * @param  \Closure $next
   * @return mixed
   */
  public function handle($request, Closure $next)
  {
    if (!Auth::user() || !in_array(Auth::user()->role, ['super', 'manager', 'seniormanager'])) {
      if ($request->ajax()) {
        return response()->json(null, 403);
      } else {
        return redirect('/login');
      }
    }
    return $next($request);
  }
}
