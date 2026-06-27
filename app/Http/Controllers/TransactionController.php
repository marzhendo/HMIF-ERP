<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Event;
use App\Http\Requests\StoreTransactionRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class TransactionController extends Controller
{
    public function index(): View
    {
        $query = Transaction::query()->with(['event', 'recorder']);

        // Filter
        $query
            ->when(request('type'), fn($q, $v) => $q->where('type', $v))
            ->when(request('event_id'), fn($q, $v) => $q->where('event_id', $v))
            ->when(request('date_from'), fn($q, $v) => $q->whereDate('date', '>=', $v))
            ->when(request('date_to'), fn($q, $v) => $q->whereDate('date', '<=', $v));

        // Summary calculations (must be done on the filtered query BEFORE pagination)
        $filteredQuery = clone $query;
        $summary = [
            'total_income'  => (clone $filteredQuery)->income()->sum('amount'),
            'total_expense' => (clone $filteredQuery)->expense()->sum('amount'),
        ];
        $summary['balance'] = $summary['total_income'] - $summary['total_expense'];

        $transactions = $query->latest('date')->paginate(20)->withQueryString();

        $events = Event::orderBy('name')->get(['id', 'name']);

        return view('finance.index', compact('transactions', 'summary', 'events'));
    }

    public function create(): View
    {
        $events = Event::orderBy('name')->get(['id', 'name']);
        return view('finance.create', compact('events'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        
        // Ensure user has a member profile
        if (!auth()->user()->member) {
            return back()->withInput()->withErrors(['member' => 'Akun Anda belum ditautkan ke data anggota. Tidak dapat mencatat transaksi.']);
        }
        
        $data['recorded_by'] = auth()->user()->member->id;

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('proofs', 'public');
        }

        Transaction::create($data);

        return redirect()->route('finance.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if ($transaction->proof) {
            Storage::disk('public')->delete($transaction->proof);
        }

        $transaction->delete();

        return redirect()->route('finance.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // Export laporan PDF
    public function export(Request $request): Response
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date|after_or_equal:date_from',
            'event_id'  => 'nullable|exists:events,id',
        ]);

        $query = Transaction::query()->with(['event', 'recorder']);

        // Apply filters identical to the index method
        $query
            ->when($request->date_from, fn($q, $v) => $q->whereDate('date', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->whereDate('date', '<=', $v))
            ->when($request->event_id, fn($q, $v) => $q->where('event_id', $v));

        $transactions = $query->latest('date')->get();

        $summary = [
            'total_income'  => $transactions->where('type', 'income')->sum('amount'),
            'total_expense' => $transactions->where('type', 'expense')->sum('amount'),
        ];
        $summary['balance'] = $summary['total_income'] - $summary['total_expense'];

        $eventName = 'Semua Event';
        if ($request->event_id) {
            $eventName = Event::find($request->event_id)?->name ?? 'Event Tidak Ditemukan';
        }

        $pdf = Pdf::loadView('finance.export', compact('transactions', 'summary', 'request', 'eventName'));

        return $pdf->download('laporan-keuangan-hmif-' . now()->format('Ymd') . '.pdf');
    }
}
