<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\Division;
use App\Models\Member;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function create(Division $division)
    {
        $members = Member::orderBy('name')->get();
        return view('organization.positions.create', compact('division', 'members'));
    }

    public function store(StorePositionRequest $request, Division $division)
    {
        $division->positions()->create($request->validated());
        return redirect()->route('organization.index')->with('success', 'Position assigned.');
    }

    public function edit(Position $position)
    {
        $members = Member::orderBy('name')->get();
        return view('organization.positions.edit', compact('position', 'members'));
    }

    public function update(UpdatePositionRequest $request, Position $position)
    {
        $position->update($request->validated());
        return redirect()->route('organization.index')->with('success', 'Position updated.');
    }

    public function destroy(Position $position)
    {
        $position->delete();
        return redirect()->route('organization.index')->with('success', 'Position deleted.');
    }
}
