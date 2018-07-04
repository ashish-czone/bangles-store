<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 23/02/18
 * Time: 7:16 PM
 */

namespace Czone\Core\Api\Classes;



use Illuminate\Contracts\Foundation\Application;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Compilers\Concerns\CompilesEchos;

class SimpleBladeCompiler extends BladeCompiler
{


    public function compileString($value){
        return $this->compileEchos($value);
    }

    public static function viewFromString($string, array $data = [])
    {
    	//dd('SimpleBladeCompiler',debug_backtrace());
        $app = app();
        /*$compiler = new SimpleBladeCompiler(
            $app['files'], $app['config']['view.compiled']
        );*/
        //$string = \Blade::compileString($string);
        $obLevel = ob_get_level();
        ob_start();
	    $data['__env'] = app(\Illuminate\View\Factory::class);
        extract($data, EXTR_SKIP);
        try {
            eval('?' . '>' . $string);
        } catch (\Exception $e) {
            while (ob_get_level() > $obLevel) ob_end_clean();
            throw $e;
        } catch (\Throwable $e) {
            while (ob_get_level() > $obLevel) ob_end_clean();
            throw new \Symfony\Component\Debug\Exception\FatalThrowableError($e);
        }
        return ob_get_clean();
    }
}