<?php namespace Czone\Core\Admin\Middleware;

use Closure;
use Czone\Core\Authorization\Models\UserRole;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Guard;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Auth;
use Redirect;


class AreaMiddleware {



    public function handle($request, Closure $next, $guard = null)
    {

        if(!$guard){
            $guard = \Route::getCurrentRoute()->getPrefix();
        }

        //Change the default guard from web to admin. This allows us to access the current logged in user via Auth::id()
        //Otherwise we'll need to access it via Auth::guard('admin')->id()
        \Config::set('auth.defaults.guard', $guard);

        \Theme::set(config('themes.'.$guard.'_theme'));

        return $next($request);

    }
}
