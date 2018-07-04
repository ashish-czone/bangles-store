<?php

namespace Czone\Theme\Themes\Controllers;

use Illuminate\Routing\Controller;

class ThemesController extends Controller
{

    public function index(){
        $themes = \App::make('igaster.themes');
        return view('themes::themes.table', ['themes' => $themes]);
    }

    public function activate($theme){
        \Cache::forever('themes.customer_theme', $theme);
        return redirect()->back()->with('success', 'Theme '.$theme.' activated');
    }
}