<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('portfolio.index', [
            'profile'      => config('portfolio.profile'),
            'skills'       => config('portfolio.skills'),
            'projects'     => config('portfolio.projects'),
            'timeline'     => config('portfolio.timeline'),
            'certificates' => config('portfolio.certificates'),
        ]);
    }
}
