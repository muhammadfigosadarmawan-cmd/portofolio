<?php
namespace App\Http\Controllers;
use App\Models\{Profile, Skill, Project, Experience, Certificate};
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index(Request $request) {
        $profile = Profile::first();
        $skills  = Skill::all()->groupBy('category');
        $projects = Project::query()
            ->when($request->category && $request->category !== 'all',
                fn($q) => $q->where('category', $request->category))
            ->latest()->get();
        $experiences = Experience::orderBy('order')->get();
        $certificates = Certificate::orderByDesc('year')->get();
        return view('home', compact('profile','skills','projects','experiences','certificates'));
    }
}