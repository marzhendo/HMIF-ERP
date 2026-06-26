<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AssetController extends Controller
{
    public function index(): View
    {
        $assets = Asset::query()
            ->withCount(['activeLoans'])
            ->when(request('status'), fn($q, $v) => $q->where('status', $v))
            ->when(request('category'), fn($q, $v) => $q->where('category', $v))
            ->when(request('search'), fn($q, $v) =>
                $q->where(function($q) use ($v) {
                    $q->where('name', 'like', "%{$v}%")
                      ->orWhere('code', 'like', "%{$v}%");
                })
            )
            ->latest()
            ->paginate(20)->withQueryString();

        return view('inventory.index', compact('assets'));
    }

    public function create(): View
    {
        return view('inventory.create');
    }

    public function store(StoreAssetRequest $request): RedirectResponse
    {
        Asset::create($request->validated());

        return redirect()->route('inventory.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    public function show(Asset $asset): View
    {
        $asset->load(['activeLoans.member', 'activeLoans.event']);

        $loanHistory = $asset->loans()
            ->with(['member', 'event'])
            ->whereNotNull('returned_at')
            ->latest('returned_at')
            ->limit(10)
            ->get();

        return view('inventory.show', compact('asset', 'loanHistory'));
    }

    public function edit(Asset $asset): View
    {
        return view('inventory.edit', compact('asset'));
    }

    public function update(UpdateAssetRequest $request, Asset $asset): RedirectResponse
    {
        if ($request->status === 'available' && $asset->activeLoans()->exists()) {
            return back()->withInput()->withErrors([
                'status' => 'Aset masih dipinjam. Kembalikan dulu sebelum mengubah status menjadi available.'
            ]);
        }

        $asset->update($request->validated());

        return redirect()->route('inventory.show', $asset)
            ->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        abort_if(
            $asset->activeLoans()->exists(),
            403,
            'Aset sedang dipinjam dan tidak dapat dihapus.'
        );

        $asset->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Aset dihapus.');
    }
}
