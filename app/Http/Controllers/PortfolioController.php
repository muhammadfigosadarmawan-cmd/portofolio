<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    /**
     * Halaman portofolio. Konten dinamis (skills, projects, experiences, certificates)
     * diambil oleh browser lewat Fetch API (public/js/portfolio.js), bukan dirender di sini.
     */
    public function index(): View
    {
        return view('portfolio.index', [
            'profile' => config('portfolio.profile'),
        ]);
    }
}
