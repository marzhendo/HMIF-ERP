<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Period;
use App\Http\Requests\StoreDivisionRequest;
use App\Http\Requests\UpdateDivisionRequest;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function create(Period $period)
    {
        return view('organization.divisions.create', compact('period'));
    }

    public function store(StoreDivisionRequest $request, Period $period)
    {
        $period->divisions()->create($request->validated());
        return redirect()->route('organization.index')->with('success', 'Division created.');
    }

    public function edit(Division $division)
    {
        return view('organization.divisions.edit', compact('division'));
    }

    public function update(UpdateDivisionRequest $request, Division $division)
    {
        $division->update($request->validated());
        return redirect()->route('organization.index')->with('success', 'Division updated.');
    }

    public function destroy(Division $division)
    {
        $division->delete();
        return redirect()->route('organization.index')->with('success', 'Division deleted.');
    }
}
