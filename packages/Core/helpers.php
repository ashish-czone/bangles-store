<?php



function block($controller, $action, $params = []){
    return App::call($controller.'@'.$action, $params);
}

function url_merge($params = []){
    return request()->url().'?'.http_build_query(array_merge(request()->query(), $params));
}

function viewFromString($string, array $data = [])
{
    return \Czone\Core\Api\Classes\SimpleBladeCompiler::viewFromString(\Blade::compileString($string), $data);
}