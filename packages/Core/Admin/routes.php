<?php
/**
 * GET /admin/login   <-- open
POST /admin/login  <-- open
GET /admin/logout  <-- open
GET /admin         <-- guarded; authentication required
 */

function getControllerClass($module, $controller, $action){
	$controllerClass = '\Czone\\'.studly_case($module).'\Controllers\\'.studly_case($controller).'Controller';
	if(class_exists($controllerClass) && method_exists($controllerClass, $action)){
		return $controllerClass;
	}
	$controllerClass = '\Czone\Core\\'.studly_case($module).'\Controllers\\'.studly_case($controller).'Controller';
	if(class_exists($controllerClass) && method_exists($controllerClass, $action)){
		return $controllerClass;
	}
	$controllerClass = '\Czone\ECommerce\\'.studly_case($module).'\Controllers\\'.studly_case($controller).'Controller';
	if(class_exists($controllerClass) && method_exists($controllerClass, $action)){
		return $controllerClass;
	}

    $controllerClass = '\Mystery\\'.studly_case($module).'\Controllers\\'.studly_case($controller).'Controller';
    if(class_exists($controllerClass) && method_exists($controllerClass, $action)){
        return $controllerClass;
    }

	$controllerClass = '\Czone\Theme\\'.studly_case($module).'\Controllers\\'.studly_case($controller).'Controller';
	if(class_exists($controllerClass) && method_exists($controllerClass, $action)){
		return $controllerClass;
	}else{
		throw new ReflectionException('No matching controller::method found');
	}
}

Route::group(['middleware' => ['web', 'pdf', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme')], 'prefix' => 'admin'], function() {

	Route::any('{module}/{controller}/{indexAction}/{params?}', function($module, $controller = null, $action, $params = null){
		$controllerClass = getControllerClass($module, $controller, $action);
		$modelClass = $controllerClass::getModelClass();

		//Second parameter to Gate authorize is an array. The first element of this array is used to identify the policy to be used and is subsequently removed and is not passed to the policy method.
		\Gate::authorize('view', [$modelClass, $modelClass]);

		$params = explode('/', $params);
		return App::call($controllerClass.'@'.$action, $params);
	})
		->where('indexAction', 'index|view|show|suggestions')
	     ->middleware('auth.admin:admin');

	Route::any('{module}/{controller}/{addAction}', function($module, $controller = null, $action, $params = null){
		$controllerClass = getControllerClass($module, $controller, $action);
		$modelClass = $controllerClass::getModelClass();

		//Second parameter to Gate authorize is an array. The first element of this array is used to identify the policy to be used and is subsequently removed and is not passed to the policy method.
		\Gate::authorize('create', [$modelClass, $modelClass]);

		$params = explode('/', $params);

		return App::call($controllerClass.'@'.$action, $params);
	})
		->where('addAction', 'add|save')
		->middleware('auth.admin:admin');

	Route::any('{module}/{controller}/{editAction}/{params}', function($module, $controller = null, $action, $params = null){
		$controllerClass = getControllerClass($module, $controller, $action);
		$modelClass = $controllerClass::getModelClass();
		$model = $modelClass::findOrFail($params);
		//Second parameter to Gate authorize is an array. The first element of this array is used to identify the policy to be used and is subsequently removed and is not passed to the policy method.
        if($action == 'updateStatus'){
            \Gate::authorize('updateStatus', [$modelClass, $model]);
        }else{
            \Gate::authorize('update', [$modelClass, $model]);
        }

		$params = explode('/', $params);

		return App::call($controllerClass.'@'.$action, $params);
	})
		->where('editAction', 'edit|update|updateStatus')
		->middleware('auth.admin:admin');

	Route::post('{module}/{controller}/{deleteAction}/{params}', function($module, $controller = null, $action, $params = null){
		$controllerClass = getControllerClass($module, $controller, $action);
		$modelClass = $controllerClass::getModelClass();
		$model = $modelClass::findOrFail($params);
		//Second parameter to Gate authorize is an array. The first element of this array is used to identify the policy to be used and is subsequently removed and is not passed to the policy method.
		\Gate::authorize($action, [$modelClass, $model]);

		$params = explode('/', $params);

		return App::call($controllerClass.'@'.$action, $params);
	})
		->where('deleteAction', 'delete(.*?)')
		->middleware('auth.admin:admin');


    /**
     * Note: 'delete' word cannot form part of any route that is intended to be called via 'GET'. This route will ensure
     * that only route patterns without delete will be called via GET.
     */
    Route::any('{module}/{controller}/{action}/{params?}', function($module, $controller = null, $action = null, $params = null){
        if(!$controller){
            $controller = $module;
        }
        if(!$action){
            $action = 'index';
        }

        $params = explode('/', $params);

        $controllerClass = getControllerClass($module, $controller, $action);

        $modelClass = $controllerClass::getModelClass();

        \Gate::authorize($action, array_merge([$modelClass, $modelClass], $params));


	    return App::call($controllerClass.'@'.$action, $params);



    })
        ->where('action', '^((?!delete)[A-Za-z0-9_-])*$')//Exclude delete from route matching
        ->where('params', '.*')
        ->middleware('auth.admin:admin')
    ;
});