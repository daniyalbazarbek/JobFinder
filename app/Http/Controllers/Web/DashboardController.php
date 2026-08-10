<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function applicant(Request $request): View
    {
        $resume = $request->user()->resumes()->first();

        return view('applicant.dashboard', [
            'resume' => $resume,
            'completion' => $this->completion($resume),
        ]);
    }

    private function completion(?Resume $resume): int
    {
        if ($resume === null) {
            return 0;
        }

        $checks = [
            $resume->summary,
            $resume->phone,
            $resume->city,
            $resume->experience_years > 0,
            $resume->education,
            ! empty($resume->skills),
            $resume->expected_salary,
        ];

        $filled = collect($checks)->filter()->count();

        return (int) round($filled / count($checks) * 100);
    }
}
