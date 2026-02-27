<?php

namespace App\Http\Controllers;

use App\Models\HelloWorkJob;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopController extends Controller
{
    /**
     * トップページ表示
     */
    public function index(Request $request): View
    {
        $helloWorkJobs = HelloWorkJob::with('company')
            ->where('is_published', true)
            ->whereNotNull('title')
            ->orderBy('posted_at', 'desc')
            ->limit(6)
            ->get();
        $jobinsJobs = \App\Models\JobinsJob::with('company')
            ->whereNotNull('title')
            ->orderBy('posted_at', 'desc')
            ->limit(6)
            ->get();
        $newWorks = $helloWorkJobs->concat($jobinsJobs)->sortByDesc('posted_at')->take(6);

        return view('index', compact('newWorks'));
    }
}
