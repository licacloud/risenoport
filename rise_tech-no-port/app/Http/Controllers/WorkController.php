<?php

namespace App\Http\Controllers;

use App\Models\HelloWorkJob;
use App\Models\JobinsJob;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class WorkController extends Controller
{
    /**
     * 求人一覧画面
     */
    public function index(Request $request): View
    {
        $helloWorkJobs = $this->getHelloWorkJob($request);
        $jobinsJobs = $this->getJobinsJob($request);
        $allWorks = $helloWorkJobs->concat($jobinsJobs)->sortByDesc('posted_at');

        $works = new LengthAwarePaginator(
            $allWorks->forPage($request->input('page', 1), 20),
            $allWorks->count(),
            20,
            $request->input('page', 1),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('works.index', compact('works'));
    }

    private function getHelloWorkJob(Request $request): Collection
    {
        $query = HelloWorkJob::with('company');

        // 検索条件
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('station', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // 雇用形態で絞り込み
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->input('employment_type'));
        }

        // 在宅勤務で絞り込み
        if ($request->has('is_remote')) {
            $query->where('is_remote', true);
        }

        // 年収で絞り込み
        if ($request->filled('min_annual_salary')) {
            $minSalary = $request->input('min_annual_salary');
            $query->where(function ($q) use ($minSalary) {
                $q->whereRaw('salary_min * 12 >= ?', [$minSalary])
                    ->orWhereRaw('salary_max * 12 >= ?', [$minSalary]);
            });
        }

        return $query->where('is_published', true)->orderBy('posted_at', 'desc')->get();
    }

    private function getJobinsJob(Request $request): Collection
    {
        $query = JobinsJob::with('company');

        // 検索条件
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('prefecture', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // 雇用形態で絞り込み
        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->input('employment_type'));
        }

        // 在宅勤務で絞り込み
        if ($request->has('is_remote')) {
            $query->where('way_of_working', 'like', '%リモート可%');
        }

        // 年収で絞り込み
        if ($request->filled('min_annual_salary')) {
            $minSalary = $request->input('min_annual_salary');
            $query->where(function ($q) use ($minSalary) {
                $q->whereRaw('salary_min >= ?', [$minSalary])
                    ->orWhereRaw('salary_max >= ?', [$minSalary]);
            });
        }

        return $query->orderBy('posted_at', 'desc')->get();
    }
}
