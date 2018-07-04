<?php

namespace Czone\Dashboard\Controllers;

use Czone\Core\Users\Models\User;
use Czone\Catalog\Models\Product;
use Illuminate\Auth\Events\Registered;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{

    public function index(){
        return response()->view('dashboard::home.index');
    }


}