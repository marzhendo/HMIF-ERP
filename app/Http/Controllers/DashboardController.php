<?php

namespace App\Http\Controllers;

use App\Models\AssetLoan;
use App\Models\Member;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Summary cards
        $totalActiveMembers = Member::where('status', 'aktif')->count();
        $totalRunningEvents = Event::where('status', 'running')->count();
        
        $totalIncome  = Transaction::income()->sum('amount');
        $totalExpense = Transaction::expense()->sum('amount');
        $cashBalance  = $totalIncome - $totalExpense;
        
        $totalBorrowedAssets = AssetLoan::whereNull('returned_at')->count();

        // Overdue loans
        $overdueLoans = AssetLoan::overdue()
            ->with(['asset', 'member'])
            ->get();

        // Active period
        $activePeriod = Period::where('is_active', true)->first();

        // Proker aktif
        $activeEvents = Event::whereIn('status', ['draft', 'approved', 'running'])
            ->with(['division', 'pic'])
            ->latest()
            ->limit(5)
            ->get();

        // Transaksi terbaru
        $recentTransactions = Transaction::with(['event', 'recorder'])
            ->latest('date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalActiveMembers',
            'totalRunningEvents',
            'cashBalance',
            'totalBorrowedAssets',
            'overdueLoans',
            'activePeriod',
            'activeEvents',
            'recentTransactions'
        ));
    }
}
