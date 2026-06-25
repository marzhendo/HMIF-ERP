<?php

namespace App\Http\Controllers;

use App\Models\Period;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $activePeriod = Period::active();

        $divisions = $activePeriod
            ? $activePeriod->divisions()->with(['positions.member'])->get()
            : collect();

        return view('organization.index', compact('activePeriod', 'divisions'));
    }
}
