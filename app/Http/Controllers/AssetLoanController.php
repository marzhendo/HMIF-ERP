<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Member;
use App\Models\Event;
use App\Http\Requests\StoreAssetLoanRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssetLoanController extends Controller
{
    public function create(Asset $asset): View
    {
        abort_unless($asset->isAvailable(), 403, 'Aset tidak tersedia untuk dipinjam.');

        $members = Member::where('status', 'aktif')->orderBy('name')->get(['id', 'name']);
        $events  = Event::whereIn('status', ['approved', 'running'])->orderBy('name')->get(['id', 'name']);

        return view('inventory.loan.create', compact('asset', 'members', 'events'));
    }

    public function store(StoreAssetLoanRequest $request, Asset $asset): RedirectResponse
    {
        abort_unless($asset->isAvailable(), 403, 'Aset tidak tersedia untuk dipinjam.');

        $asset->loans()->create($request->validated());

        $asset->update(['status' => 'borrowed']);

        return redirect()->route('inventory.show', $asset)
            ->with('success', 'Peminjaman aset berhasil dicatat.');
    }

    public function returnAsset(AssetLoan $loan): RedirectResponse
    {
        abort_if($loan->returned_at !== null, 422, 'Aset ini sudah dikembalikan.');

        $loan->update(['returned_at' => today()]);

        $stillBorrowed = $loan->asset->activeLoans()->exists();
        $loan->asset->update([
            'status' => $stillBorrowed ? 'borrowed' : 'available'
        ]);

        return redirect()->route('inventory.show', $loan->asset)
            ->with('success', 'Aset berhasil dikembalikan.');
    }
}
