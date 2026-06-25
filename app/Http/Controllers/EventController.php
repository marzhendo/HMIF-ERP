<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Division;
use App\Models\Period;
use App\Models\Member;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->with(['division', 'pic'])
            ->when(request('status'), fn($q, $v) => $q->where('status', $v))
            ->when(request('division_id'), fn($q, $v) => $q->where('division_id', $v))
            ->when(request('search'), fn($q, $v) =>
                $q->where('name', 'like', "%{$v}%")
            )
            ->latest()
            ->paginate(15);

        $divisions = Division::where('period_id', Period::active()?->id)->get();

        return view('events.index', compact('events', 'divisions'));
    }

    public function create(): View
    {
        $divisions = Division::where('period_id', Period::active()?->id)->get();
        $members = Member::orderBy('name')->get();
        return view('events.create', compact('divisions', 'members'));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated());

        return redirect()->route('events.show', $event)
            ->with('success', 'Program kerja berhasil dibuat.');
    }

    public function show(Event $event): View
    {
        $event->load(['division', 'pic', 'members']);
        $members = Member::orderBy('name')->get(); // for adding new panitia
        return view('events.show', compact('event', 'members'));
    }

    public function edit(Event $event): View
    {
        $divisions = Division::where('period_id', Period::active()?->id)->get();
        $members = Member::orderBy('name')->get();
        return view('events.edit', compact('event', 'divisions', 'members'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('events.show', $event)
            ->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        abort_if(
            !in_array($event->status, ['draft', 'cancelled']),
            403,
            'Hanya event draft atau cancelled yang dapat dihapus.'
        );

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Program kerja dihapus.');
    }

    public function transition(Request $request, Event $event): RedirectResponse
    {
        $newStatus = $request->input('status');

        abort_unless($event->canTransitionTo($newStatus), 422, 'Transisi status tidak valid.');

        $data = ['status' => $newStatus];

        if ($newStatus === 'done') {
            $request->validate([
                'evaluation' => 'required|string|min:10',
            ]);
            $data['evaluation'] = $request->input('evaluation');
        }

        $event->update($data);

        return redirect()->route('events.show', $event)
            ->with('success', "Status diubah ke '{$newStatus}'.");
    }
}
