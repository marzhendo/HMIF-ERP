<?php

namespace App\Http\Controllers;

use App\Models\AssetLoan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Eloquent returns an empty collection if no records exist
        $overdueLoans = AssetLoan::overdue()
            ->with(['asset', 'member'])
            ->get();

        return view('dashboard', compact('overdueLoans'));
    }
}
