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

        // --- Chart Data Phase 7 ---
        // 1. Pemasukan vs Pengeluaran (6 bulan terakhir)
        $monthlyFinance = Transaction::selectRaw("
                DATE_FORMAT(date, '%Y-%m') as month,
                SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
            ")
            ->where('date', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // 2. Distribusi Status Proker
        $eventStatusDistribution = Event::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // 3. Anggota per Divisi
        $membersByDivision = \App\Models\Division::where('period_id', Period::active()?->id)
            ->withCount('positions')
            ->get(['id', 'name']);

        // 4. Tren Saldo Kas (Running Balance)
        // Note: Pendekatan running balance di PHP (looping collection) cukup efisien untuk skala data saat ini (belasan/puluhan transaksi),
        // namun BUKAN solusi yang scalable untuk jangka panjang jika data transaksi tumbuh hingga ribuan baris. 
        // Jika data membesar, perlu diubah menggunakan query SQL dengan window function (SUM() OVER (...)).
        $dailyNet = Transaction::selectRaw("
                date,
                SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END) as net_change
            ")
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $runningBalance = 0;
        $balanceTrend = $dailyNet->map(function ($day) use (&$runningBalance) {
            $runningBalance += $day->net_change;
            // The date might be a carbon instance or a string depending on DB, but 'date' field in Transaction is a date string or Carbon.
            // If it's cast to date, we format it. If not, it's already a string like Y-m-d.
            $dateStr = is_string($day->date) ? $day->date : (method_exists($day->date, 'format') ? $day->date->format('Y-m-d') : $day->date);
            return ['date' => $dateStr, 'balance' => $runningBalance];
        });

        return view('dashboard', compact(
            'totalActiveMembers',
            'totalRunningEvents',
            'cashBalance',
            'totalBorrowedAssets',
            'overdueLoans',
            'activePeriod',
            'activeEvents',
            'recentTransactions',
            'monthlyFinance',
            'eventStatusDistribution',
            'membersByDivision',
            'balanceTrend'
        ));
    }
}
