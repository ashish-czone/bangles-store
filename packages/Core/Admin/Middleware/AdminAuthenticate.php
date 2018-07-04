<?php namespace Czone\Core\Admin\Middleware;

use Closure;
use Czone\Core\Authorization\Models\UserRole;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Auth;
use Redirect;


class AdminAuthenticate {



    public function handle(Request $request, Closure $next, $guard = null)
    {
        //Change the default guard from web to admin. This allows us to access the current logged in user via Auth::id()
        //Otherwise we'll need to access it via Auth::guard('admin')->id()
        if(!$guard){
            $guard = $request->segment(1);
        }
        \Config::set('auth.defaults.guard', $guard);

        if (Auth::guard($guard)->guest()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response('Unauthorized.', 401);
            } else {
                return redirect(route($guard.'.login'));
            }
        }
        return $next($request);

    }
}
