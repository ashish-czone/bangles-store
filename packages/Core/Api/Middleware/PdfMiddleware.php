<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 04/05/18
 * Time: 2:35 PM
 */

namespace Czone\Core\Api\Middleware;


use Illuminate\Http\Response;

class PdfMiddleware
{

    public function handle($request, \Closure $next)
    {
        /**
         * @var Response $response
         */
        $response = $next($request);

        // Perform action
        if($request->input('pdf')){
            return response()->pdf($response->getContent(), \Request::input('name', 'file.pdf'), \Request::input('inline', 1));
        }
        return $response;
    }

}