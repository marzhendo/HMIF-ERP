<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Http\Requests\StorePeriodRequest;
use App\Http\Requests\UpdatePeriodRequest;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = Period::orderBy('year_start', 'desc')->get();
        return view('organization.periods.index', compact('periods'));
    }

    public function create()
    {
        return view('organization.periods.create');
    }

    public function store(StorePeriodRequest $request)
    {
        Period::create($request->validated());
        return redirect()->route('organization.periods.index')->with('success', 'Period created.');
    }

    public function edit(Period $period)
    {
        return view('organization.periods.edit', compact('period'));
    }

    public function update(UpdatePeriodRequest $request, Period $period)
    {
        $period->update($request->validated());
        return redirect()->route('organization.periods.index')->with('success', 'Period updated.');
    }

    public function destroy(Period $period)
    {
        $period->delete();
        return redirect()->route('organization.periods.index')->with('success', 'Period deleted.');
    }

    public function activate(Period $period)
    {
        Period::where('is_active', true)->update(['is_active' => false]);
        $period->update(['is_active' => true]);

        return redirect()->route('organization.periods.index')->with('success', "Period '{$period->name}' is now active.");
    }
}
