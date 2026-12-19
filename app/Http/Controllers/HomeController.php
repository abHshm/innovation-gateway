<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Idea;
use App\Models\Partner;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'ideasCount' => Idea::count(),
            'projectsCount' => Project::count(),
            'partnersCount' => Partner::where('status', 'active')->count(),
            'events' => Event::where('starts_at', '>=', now())->orderBy('starts_at')->take(3)->get(),
        ]);
    }

    public function setLocale(string $locale)
    {
        abort_unless(in_array($locale, ['ar', 'en']), 404);
        session(['locale' => $locale]);

        return back();
    }

    public function dashboard()
    {
        $user = auth()->user();
        $data = [];

        if ($user->isStaff()) {
            $data['byStatus'] = Idea::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
            $data['byStage'] = Project::selectRaw('stage, count(*) as total')->groupBy('stage')->pluck('total', 'stage');
            $data['pending'] = Idea::with(['user', 'category'])->whereIn('status', ['submitted', 'under_review'])->latest()->take(6)->get();
            $data['usersCount'] = \App\Models\User::count();
        } else {
            $data['myIdeas'] = $user->ideas()->latest()->take(5)->get();
            $data['myProjects'] = $user->projects()->latest()->take(5)->get();
        }
        $data['events'] = Event::where('starts_at', '>=', now())->orderBy('starts_at')->take(3)->get();
        $data['partnersCount'] = Partner::where('status', 'active')->count();

        return view('dashboard', $data);
    }
}
