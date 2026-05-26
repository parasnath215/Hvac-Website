<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return Inertia::render('HomePage');
    }

    public function about()
    {
        return Inertia::render('AboutPage');
    }

    public function services()
    {
        return Inertia::render('ServicesPage');
    }

    public function industries()
    {
        return Inertia::render('IndustriesPage');
    }

    public function contact()
    {
        return Inertia::render('ContactPage');
    }
}
