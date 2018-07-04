<?php


namespace Czone\Cms\Controllers;

use Czone\Cms\Models\Page;
use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Routing\Controller;

class PagesController extends Controller
{

    use CrudControllerTrait;

    protected function getViewNamespace():string {
        return 'cms::pages.';
    }

    public function display(Page $page){
        return view('cms::pages.display', ['page' => $page]);
    }
}