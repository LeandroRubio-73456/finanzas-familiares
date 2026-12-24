<?php

namespace App\Http\Controllers;

use App\Services\MonthlySummary;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, HouseholdController $households, MonthlySummary $summary)
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $month = $request->query('month') ?: now()->format('Y-m');
        $home = $households->current($request);
        $data = $summary->forMonth($home, $month);

        return view('dashboard', compact('home', 'month', 'data'));
    }
}
