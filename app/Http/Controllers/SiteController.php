<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function landing(): View
    {
        return view('pages.landing', ['pageTitle' => null]);
    }

    public function plans(): View
    {
        return view('pages.plans', ['pageTitle' => 'Planos']);
    }

    public function modalities(): View
    {
        return view('pages.modalities', ['pageTitle' => 'Modalidades']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
