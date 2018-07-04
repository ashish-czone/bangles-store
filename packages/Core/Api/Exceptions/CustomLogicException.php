<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 25/01/18
 * Time: 2:58 PM
 */

namespace Czone\Core\Api\Exceptions;


use Throwable;

class CustomLogicException extends \RuntimeException
{
    private $route;
    private $linkTitle;

    public function setLink(string $linkTitle, string $route){
        $this->route = $route;
        $this->linkTitle = $linkTitle;
        return $this;
    }

    public function getRoute(){
        return $this->route;
    }

    public function getLinkTitle(){
        return $this->linkTitle;
    }

    public function render(){
    	if(\Request::wantsJson() || \Request::ajax()){
    		return response($this->getMessage(), 423);
	    }else{
		    return redirect()->back()->with(['failure' => $this->getMessage()]);
	    }

    }
}