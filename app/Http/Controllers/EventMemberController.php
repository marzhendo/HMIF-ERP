<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class EventMemberController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'role'      => 'required|string|max:100',
        ]);

        $event->members()->syncWithoutDetaching([
            $request->member_id => ['role' => $request->role]
        ]);

        return back()->with('success', 'Panitia berhasil ditambahkan.');
    }

    public function destroy(Event $event, Member $member): RedirectResponse
    {
        $event->members()->detach($member->id);

        return back()->with('success', 'Panitia dihapus dari event.');
    }
}
